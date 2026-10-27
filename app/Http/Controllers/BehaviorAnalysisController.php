<?php

namespace App\Http\Controllers;

use App\Services\CustomerBehaviorAnalysisService;
use App\Services\ProductBehaviorAnalysisService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BehaviorAnalysisController extends Controller
{
    protected $customerService;
    protected $productService;

    public function __construct(
        CustomerBehaviorAnalysisService $customerService,
        ProductBehaviorAnalysisService $productService
    ) {
        $this->customerService = $customerService;
        $this->productService = $productService;
    }

    public function index(Request $request)
    {
        $period = $request->get('period', '30_days');
        
        $endDate = Carbon::now();
        $startDate = Carbon::now();

        switch ($period) {
            case 'today':
                $startDate = Carbon::today();
                break;
            case '7_days':
                $startDate = Carbon::today()->subDays(6); // including today
                break;
            case '30_days':
                $startDate = Carbon::today()->subDays(29);
                break;
            case 'this_month':
                $startDate = Carbon::today()->startOfMonth();
                break;
            case 'last_month':
                $startDate = Carbon::today()->subMonth()->startOfMonth();
                $endDate = Carbon::today()->subMonth()->endOfMonth();
                break;
            case 'custom':
                if ($request->has('start_date') && $request->has('end_date')) {
                    $startDate = Carbon::parse($request->get('start_date'));
                    $endDate = Carbon::parse($request->get('end_date'));
                } else {
                    $startDate = Carbon::today()->subDays(29);
                }
                break;
            default:
                $startDate = Carbon::today()->subDays(29);
        }

        $customerData = $this->customerService->analyzeCustomers($startDate, $endDate);
        $productData = $this->productService->analyzeProducts($startDate, $endDate);

        return view('pages.behavior.index', [
            'period' => $period,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'customerData' => $customerData,
            'productData' => $productData,
        ]);
    }
}
