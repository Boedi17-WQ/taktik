<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSaleRequest;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Services\SalesTransactionService;
use Exception;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    public function __construct(
        private SalesTransactionService $transactionService
    ) {}

    public function index(Request $request)
    {
        $query = Sale::with(['customer', 'user'])->latest();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->whereLike('invoice_number', '%'.$request->search.'%')
                    ->orWhereHas('customer', function ($sub) use ($request) {
                        $sub->whereLike('name', '%'.$request->search.'%');
                    });
            });
        }

        if ($request->has('date') && $request->date != '') {
            $query->whereDate('sale_date', $request->date);
        }

        if ($request->has('status') && $request->status != '') {
            $query->where('payment_status', $request->status);
        }

        $sales = $query->paginate(10)->withQueryString();

        return view('pages.sales.index', compact('sales'));
    }

    public function create()
    {
        $customers = Customer::orderBy('name')->get();
        // Load products that are active and available (stock > 0) with their multi-units
        $products = Product::where('is_active', true)
            ->where('stock', '>', 0)
            ->with('units')
            ->orderBy('name')
            ->get();

        return view('pages.sales.create', compact('customers', 'products'));
    }

    public function store(StoreSaleRequest $request)
    {
        try {
            $sale = $this->transactionService->createTransaction($request->validated());

            return redirect()->route('sales.show', $sale)->with('success', 'Transaksi berhasil disimpan.');
        } catch (Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show(Sale $sale)
    {
        $sale->load(['customer', 'user', 'saleDetails.product', 'saleDetails.productUnit']);

        return view('pages.sales.show', compact('sale'));
    }
}
