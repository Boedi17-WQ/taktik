<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Sale;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class CustomerBehaviorAnalysisService
{
    private function getValidSalesQuery(Carbon $startDate, Carbon $endDate)
    {
        return Sale::where('payment_status', 'Lunas')
            ->whereBetween('sale_date', [
                $startDate->startOfDay()->format('Y-m-d H:i:s'),
                $endDate->endOfDay()->format('Y-m-d H:i:s')
            ]);
    }

    public function analyzeCustomers(Carbon $startDate, Carbon $endDate): array
    {
        // To get full customer list with their behavior
        $customers = Customer::all();
        
        $sales = $this->getValidSalesQuery($startDate, $endDate)
            ->with(['saleDetails'])
            ->get();

        $analysis = [];
        $totalCustomersActive = 0;
        $totalTransactionsAll = 0;
        $totalSpendAll = 0;

        foreach ($customers as $customer) {
            $analysis[$customer->id] = [
                'id' => $customer->id,
                'name' => $customer->name,
                'phone' => $customer->phone,
                'transactions' => 0,
                'total_spend' => 0,
                'total_quantity' => 0,
                'avg_transaction' => 0,
                'last_transaction_date' => null,
                'days_since_last' => null,
            ];
        }

        foreach ($sales as $sale) {
            $customerId = $sale->customer_id;
            if (isset($analysis[$customerId])) {
                $analysis[$customerId]['transactions'] += 1;
                $analysis[$customerId]['total_spend'] += (float) $sale->total_amount;
                
                $quantity = 0;
                foreach ($sale->saleDetails as $detail) {
                    $quantity += $detail->quantity;
                }
                $analysis[$customerId]['total_quantity'] += $quantity;
                
                $saleDate = Carbon::parse($sale->sale_date);
                if (!$analysis[$customerId]['last_transaction_date'] || $saleDate->greaterThan($analysis[$customerId]['last_transaction_date'])) {
                    $analysis[$customerId]['last_transaction_date'] = $saleDate;
                }

                $totalTransactionsAll++;
                $totalSpendAll += (float) $sale->total_amount;
            }
        }

        foreach ($analysis as $id => &$data) {
            if ($data['transactions'] > 0) {
                $totalCustomersActive++;
                $data['avg_transaction'] = $data['total_spend'] / $data['transactions'];
                $data['days_since_last'] = $data['last_transaction_date'] ? (int) $data['last_transaction_date']->diffInDays(now()) : null;
            }
        }

        // Sort by total_spend descending
        usort($analysis, fn($a, $b) => $b['total_spend'] <=> $a['total_spend']);

        return [
            'customers' => $analysis,
            'summary' => [
                'active_customers' => $totalCustomersActive,
                'total_transactions' => $totalTransactionsAll,
                'total_spend' => $totalSpendAll,
                'avg_transaction_all' => $totalTransactionsAll > 0 ? $totalSpendAll / $totalTransactionsAll : 0,
            ]
        ];
    }
}
