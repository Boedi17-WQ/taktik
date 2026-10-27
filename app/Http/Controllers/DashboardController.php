<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index(\App\Services\SalesAnalyticsService $analyticsService)
    {
        $startDate = \Carbon\Carbon::now()->subDays(30);
        $endDate = \Carbon\Carbon::now();

        $kpis = $analyticsService->getKPIs($startDate, $endDate);
        $totalRevenue = $kpis['revenue'];
        $totalTransactions = $kpis['transactions'];
        
        $totalCustomers = Customer::count();
        $activeProducts = Product::where('stock', '>', 0)->count();

        $recentTransactions = Sale::with('customer')
            ->latest()
            ->take(5)
            ->get();

        // Get insights for dashboard
        $products = $analyticsService->getProductPerformance($startDate, $endDate);
        $categories = $analyticsService->getCategoryPerformance($startDate, $endDate);
        $insights = $analyticsService->getInsights($kpis, $products, $categories);
        // And trend for dashboard chart
        $trend = $analyticsService->getSalesTrend($startDate, $endDate);

        return view('dashboard', compact(
            'totalRevenue',
            'totalTransactions',
            'totalCustomers',
            'activeProducts',
            'recentTransactions',
            'insights',
            'trend',
            'kpis'
        ));
    }
}
