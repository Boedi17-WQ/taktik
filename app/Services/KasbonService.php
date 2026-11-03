<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\DebtPayment;
use App\Models\Sale;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class KasbonService
{
    /**
     * Get aggregate KPI metrics for Kasbon / Receivables.
     */
    public function getSummary(): array
    {
        $pendingSales = Sale::where('payment_status', 'Pending')->get();

        $totalReceivables = (float) $pendingSales->sum(fn ($sale) => $sale->remaining_debt);
        $activeInvoicesCount = $pendingSales->count();

        // Distinct customer count (including walk-in if any)
        $namedDebtorIds = $pendingSales->pluck('customer_id')->filter()->unique();
        $hasWalkInDebtors = $pendingSales->contains(fn ($s) => empty($s->customer_id));
        $debtorsCount = $namedDebtorIds->count() + ($hasWalkInDebtors ? 1 : 0);

        // Payments collected this month
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        $collectedThisMonth = (float) DebtPayment::whereBetween('payment_date', [$startOfMonth, $endOfMonth])->sum('amount');
        $collectedAllTime = (float) DebtPayment::sum('amount');

        return [
            'total_receivables' => $totalReceivables,
            'active_invoices_count' => $activeInvoicesCount,
            'debtors_count' => $debtorsCount,
            'collected_this_month' => $collectedThisMonth,
            'collected_all_time' => $collectedAllTime,
        ];
    }

    /**
     * Get paginated invoices with flexible filtering.
     */
    public function getPaginatedInvoices(Request $request, int $perPage = 15): LengthAwarePaginator
    {
        $status = $request->input('status', 'Pending'); // default only active kasbon
        $query = Sale::with(['customer', 'user', 'debtPayments'])->latest('sale_date');

        if ($status === 'Pending') {
            $query->where('payment_status', 'Pending');
        } elseif ($status === 'Lunas') {
            // Invoices that were previously kasbon (have debt payments) and are now Lunas
            $query->where('payment_status', 'Lunas')
                ->whereHas('debtPayments');
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'LIKE', "%{$search}%")
                    ->orWhereHas('customer', function ($cq) use ($search) {
                        $cq->where('name', 'LIKE', "%{$search}%")
                            ->orWhere('phone', 'LIKE', "%{$search}%");
                    });
            });
        }

        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->input('customer_id'));
        }

        if ($request->filled('date_from')) {
            $query->whereDate('sale_date', '>=', $request->input('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('sale_date', '<=', $request->input('date_to'));
        }

        return $query->paginate($perPage)->withQueryString();
    }

    /**
     * Get debtor customer list with aggregated remaining debt and invoice counts.
     */
    public function getCustomerDebtors(): Collection
    {
        $pendingSales = Sale::where('payment_status', 'Pending')
            ->with('customer')
            ->get();

        $grouped = $pendingSales->groupBy(fn ($sale) => $sale->customer_id ?? 'walk-in');

        $debtors = $grouped->map(function ($sales, $key) {
            $first = $sales->first();
            $customerName = $key === 'walk-in' ? 'Pelanggan Umum (Walk-in)' : ($first->customer->name ?? 'Pelanggan');
            $customerPhone = $key === 'walk-in' ? '-' : ($first->customer->phone ?? '-');
            $customerId = $key === 'walk-in' ? null : $key;

            $totalDebt = (float) $sales->sum(fn ($s) => $s->remaining_debt);
            $totalInvoices = $sales->count();
            $oldestSale = $sales->sortBy('sale_date')->first();

            return [
                'customer_id' => $customerId,
                'name' => $customerName,
                'phone' => $customerPhone,
                'is_walk_in' => $key === 'walk-in',
                'total_debt' => $totalDebt,
                'invoices_count' => $totalInvoices,
                'oldest_date' => $oldestSale ? $oldestSale->sale_date : null,
                'latest_date' => $sales->sortByDesc('sale_date')->first()?->sale_date,
            ];
        })->values();

        // Sort descending by total debt
        return $debtors->sortByDesc('total_debt')->values();
    }

    /**
     * Record a debt payment (installment or full payoff).
     *
     * @throws Exception
     */
    public function recordPayment(Sale $sale, array $data, ?User $user = null): DebtPayment
    {
        return DB::transaction(function () use ($sale, $data, $user) {
            // Lock sale record to avoid race conditions
            $sale = Sale::lockForUpdate()->findOrFail($sale->id);

            if ($sale->payment_status === 'Lunas') {
                throw new Exception('Nota transaksi ini sudah lunas sebelumnya.');
            }

            $amount = (float) ($data['amount'] ?? 0);
            if ($amount <= 0) {
                throw new Exception('Nominal pembayaran harus lebih dari Rp 0.');
            }

            $remaining = $sale->remaining_debt;
            // Cap settled amount at the remaining debt
            $settledAmount = min($amount, $remaining);

            $payment = DebtPayment::create([
                'sale_id' => $sale->id,
                'user_id' => $user?->id ?? auth()->id(),
                'payment_date' => $data['payment_date'] ?? now(),
                'amount' => $settledAmount,
                'payment_method' => $data['payment_method'] ?? 'Tunai',
                'notes' => $data['notes'] ?? null,
            ]);

            // Increment paid amount
            $sale->paid_amount += $settledAmount;

            // Check if fully paid
            if ($sale->paid_amount >= (float) $sale->total_amount) {
                $sale->payment_status = 'Lunas';
            }

            $sale->save();

            return $payment;
        });
    }
}
