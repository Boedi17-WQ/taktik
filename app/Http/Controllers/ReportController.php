<?php

namespace App\Http\Controllers;

use App\Services\ReportService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function __construct(
        protected ReportService $reportService
    ) {}

    /**
     * Display the comprehensive Reports dashboard.
     */
    public function index(Request $request)
    {
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'tab' => 'nullable|string|in:sales,products,inventory',
        ], [
            'end_date.after_or_equal' => 'Tanggal akhir laporan tidak boleh lebih awal dari tanggal mulai.',
            'start_date.date' => 'Format tanggal mulai tidak valid.',
            'end_date.date' => 'Format tanggal akhir tidak valid.',
        ]);

        [$startDate, $endDate] = $this->resolveDates(
            $request->input('start_date'),
            $request->input('end_date')
        );

        $tab = $request->input('tab', 'sales');

        // Fetch reports data
        $salesData = $this->reportService->getSalesReport($startDate, $endDate);
        $productPerformance = $this->reportService->getProductPerformanceReport($startDate, $endDate);
        $inventoryData = $this->reportService->getInventoryStatusReport();

        $startDateFormatted = $startDate->format('Y-m-d');
        $endDateFormatted = $endDate->format('Y-m-d');
        $periodLabel = $startDate->translatedFormat('d M Y').' — '.$endDate->translatedFormat('d M Y');

        return view('pages.reports.index', compact(
            'startDate',
            'endDate',
            'startDateFormatted',
            'endDateFormatted',
            'periodLabel',
            'tab',
            'salesData',
            'productPerformance',
            'inventoryData'
        ));
    }

    /**
     * Export sales report to Excel-compatible CSV.
     */
    public function exportCsv(Request $request)
    {
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ], [
            'end_date.after_or_equal' => 'Tanggal akhir laporan tidak boleh lebih awal dari tanggal mulai.',
            'start_date.date' => 'Format tanggal mulai tidak valid.',
            'end_date.date' => 'Format tanggal akhir tidak valid.',
        ]);

        [$startDate, $endDate] = $this->resolveDates(
            $request->input('start_date'),
            $request->input('end_date')
        );

        return $this->reportService->exportTransactionsCsv($startDate, $endDate);
    }

    /**
     * Export full business report to downloadable true PDF document.
     */
    public function exportPdf(Request $request)
    {
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ], [
            'end_date.after_or_equal' => 'Tanggal akhir laporan tidak boleh lebih awal dari tanggal mulai.',
            'start_date.date' => 'Format tanggal mulai tidak valid.',
            'end_date.date' => 'Format tanggal akhir tidak valid.',
        ]);

        [$startDate, $endDate] = $this->resolveDates(
            $request->input('start_date'),
            $request->input('end_date')
        );

        $filename = sprintf(
            'TAKTIK-Laporan-Penjualan-%s-sampai-%s.pdf',
            $startDate->format('Y-m-d'),
            $endDate->format('Y-m-d')
        );

        $pdf = $this->reportService->generatePdf($startDate, $endDate);

        return $pdf->download($filename);
    }

    /**
     * Resolve date range with sensible defaults (start of current month to today).
     */
    protected function resolveDates(?string $startInput, ?string $endInput): array
    {
        if (! empty($startInput) && ! empty($endInput)) {
            $startDate = Carbon::parse($startInput)->startOfDay();
            $endDate = Carbon::parse($endInput)->endOfDay();
        } elseif (! empty($startInput)) {
            $startDate = Carbon::parse($startInput)->startOfDay();
            $endDate = Carbon::now()->endOfDay();
        } else {
            // Default: 30 days window up to today
            $startDate = Carbon::today()->subDays(29)->startOfDay();
            $endDate = Carbon::now()->endOfDay();
        }

        return [$startDate, $endDate];
    }
}
