<?php

namespace App\Http\Controllers;

use App\Services\SalesAnalyticsService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SalesAnalyticsController extends Controller
{
    private SalesAnalyticsService $analyticsService;

    public function __construct(SalesAnalyticsService $analyticsService)
    {
        $this->analyticsService = $analyticsService;
    }

    public function index(Request $request)
    {
        // Parse dates
        $startDate = $request->filled('start_date') 
            ? Carbon::parse($request->start_date) 
            : Carbon::now()->subDays(30);
            
        $endDate = $request->filled('end_date') 
            ? Carbon::parse($request->end_date) 
            : Carbon::now();

        // Validate dates
        if ($startDate->gt($endDate)) {
            return back()->with('error', 'Tanggal mulai tidak boleh lebih dari tanggal akhir.');
        }

        // Fetch data
        $kpis = $this->analyticsService->getKPIs($startDate, $endDate);
        $trend = $this->analyticsService->getSalesTrend($startDate, $endDate);
        $products = $this->analyticsService->getProductPerformance($startDate, $endDate);
        $categories = $this->analyticsService->getCategoryPerformance($startDate, $endDate);
        $customers = $this->analyticsService->getCustomerPerformance($startDate, $endDate);
        $insights = $this->analyticsService->getInsights($kpis, $products, $categories);

        return view('pages.analytics.index', compact(
            'startDate',
            'endDate',
            'kpis',
            'trend',
            'products',
            'categories',
            'customers',
            'insights'
        ));
    }
}
