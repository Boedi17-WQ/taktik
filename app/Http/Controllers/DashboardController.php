<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Services\SalesAnalyticsService;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index(SalesAnalyticsService $analyticsService)
    {
        $startDate = Carbon::now()->subDays(30);
        $endDate = Carbon::now();

        $kpis = $analyticsService->getKPIs($startDate, $endDate);
        $totalRevenue = $kpis['revenue'];
        $totalProfit = $kpis['profit'];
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
            'totalProfit',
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
