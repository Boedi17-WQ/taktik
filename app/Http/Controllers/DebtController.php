<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDebtPaymentRequest;
use App\Models\Sale;
use App\Services\KasbonService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DebtController extends Controller
{
    public function __construct(
        protected KasbonService $kasbonService
    ) {}

    /**
     * Display the kasbon book dashboard and lists.
     */
    public function index(Request $request): View
    {
        $summary = $this->kasbonService->getSummary();
        $invoices = $this->kasbonService->getPaginatedInvoices($request);
        $debtorCustomers = $this->kasbonService->getCustomerDebtors();

        return view('pages.debts.index', compact('summary', 'invoices', 'debtorCustomers'));
    }

    /**
     * Display the details of a specific kasbon invoice with payment history.
     */
    public function show(Sale $sale): View
    {
        $sale->load(['customer', 'user', 'saleDetails.product', 'debtPayments.user']);

        return view('pages.debts.show', compact('sale'));
    }

    /**
     * Record a payment (installment or full payoff) for a kasbon invoice.
     */
    public function storePayment(StoreDebtPaymentRequest $request, Sale $sale): RedirectResponse
    {
        try {
            $validated = $request->validated();
            $tenderedAmount = (float) ($validated['amount'] ?? 0);
            $payment = $this->kasbonService->recordPayment($sale, $validated);

            $freshSale = $sale->fresh();
            if ($freshSale->payment_status === 'Lunas') {
                $message = "Pembayaran berhasil! Nota {$freshSale->invoice_number} telah LUNAS dan tercatat di laporan pendapatan toko.";
                if ($tenderedAmount > (float) $payment->amount) {
                    $change = $tenderedAmount - (float) $payment->amount;
                    $message .= ' Kembalian kasir: Rp '.number_format($change, 0, ',', '.').'.';
                }
            } else {
                $remainingFormatted = number_format((float) $freshSale->remaining_debt, 0, ',', '.');
                $paidFormatted = number_format((float) $payment->amount, 0, ',', '.');
                $message = "Cicilan kasbon sebesar Rp {$paidFormatted} berhasil dicatat. Sisa kasbon yang belum lunas: Rp {$remainingFormatted}.";
            }

            return redirect()->route('debts.show', $sale)->with('success', $message);
        } catch (Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }
}
