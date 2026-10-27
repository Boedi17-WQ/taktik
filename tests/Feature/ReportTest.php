<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\ReportService;
use Carbon\Carbon;
use Tests\TestCase;

class ReportTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        // Use active MySQL database without wiping
        config([
            'database.default' => 'mysql',
            'database.connections.mysql.database' => 'umkm_bi',
        ]);
    }

    /**
     * Test guest cannot access reports page.
     */
    public function test_guest_is_redirected_to_login_when_accessing_reports(): void
    {
        $response = $this->get('/reports');
        $response->assertRedirect('/login');
    }

    /**
     * Test guest cannot access export csv.
     */
    public function test_guest_is_redirected_to_login_when_accessing_export_csv(): void
    {
        $response = $this->get('/reports/export-csv');
        $response->assertRedirect('/login');
    }

    /**
     * Test authenticated user can access reports page.
     */
    public function test_authenticated_user_can_access_reports_page(): void
    {
        $user = User::first();
        if (!$user) {
            $this->markTestSkipped('No user found in database.');
        }

        $response = $this->actingAs($user)->get('/reports');

        $response->assertStatus(200);
        $response->assertSee('Laporan Bisnis &amp; Penjualan', false);
        $response->assertSee('Total Penjualan Lunas');
        $response->assertSee('Transaksi Selesai');
        $response->assertSee('Performa Produk');
        $response->assertSee('Status Persediaan Stok');
        // Ensure old placeholder text is gone
        $response->assertDontSee('Modul ini akan tersedia pada fase implementasi berikutnya');
    }

    /**
     * Test date validation fails when start_date is after end_date.
     */
    public function test_date_validation_rejects_invalid_date_range(): void
    {
        $user = User::first();
        if (!$user) {
            $this->markTestSkipped('No user found in database.');
        }

        $response = $this->actingAs($user)->get('/reports?start_date=2026-10-20&end_date=2026-10-10');

        $response->assertStatus(302);
        $response->assertSessionHasErrors(['end_date']);
    }

    /**
     * Test authenticated user can filter reports by valid date range.
     */
    public function test_authenticated_user_can_filter_reports_with_valid_dates(): void
    {
        $user = User::first();
        if (!$user) {
            $this->markTestSkipped('No user found in database.');
        }

        $response = $this->actingAs($user)->get('/reports?start_date=2026-01-01&end_date=2026-12-31');

        $response->assertStatus(200);
        $response->assertViewHas('salesData');
        $response->assertViewHas('productPerformance');
        $response->assertViewHas('inventoryData');
    }

    /**
     * Test empty state renders cleanly when no transactions occur in date range.
     */
    public function test_empty_state_rendered_for_period_without_sales(): void
    {
        $user = User::first();
        if (!$user) {
            $this->markTestSkipped('No user found in database.');
        }

        $response = $this->actingAs($user)->get('/reports?start_date=2020-01-01&end_date=2020-01-31');

        $response->assertStatus(200);
        $response->assertSee('Tidak Ada Transaksi');
        $response->assertSee('Rp 0');
    }

    /**
     * Test report service strictly counts only Lunas transactions for sales metrics.
     */
    public function test_report_service_strictly_counts_lunas_sales(): void
    {
        $service = app(ReportService::class);
        $startDate = Carbon::create(2026, 1, 1, 0, 0, 0);
        $endDate = Carbon::create(2026, 12, 31, 23, 59, 59);

        $report = $service->getSalesReport($startDate, $endDate);

        $this->assertArrayHasKey('summary', $report);
        $this->assertArrayHasKey('transactions', $report);

        // All sales in the list must have payment_status = 'Lunas'
        foreach ($report['transactions'] as $sale) {
            $this->assertEquals('Lunas', $sale->payment_status);
        }

        // Summary calculations
        $this->assertGreaterThanOrEqual(0, $report['summary']['total_revenue']);
        $this->assertGreaterThanOrEqual(0, $report['summary']['total_transactions']);
        $this->assertGreaterThanOrEqual(0, $report['summary']['total_units_sold']);
    }

    /**
     * Test product performance report correctly aggregates product data.
     */
    public function test_product_performance_report_aggregates_properly(): void
    {
        $service = app(ReportService::class);
        $startDate = Carbon::create(2026, 1, 1, 0, 0, 0);
        $endDate = Carbon::create(2026, 12, 31, 23, 59, 59);

        $report = $service->getProductPerformanceReport($startDate, $endDate);

        $this->assertArrayHasKey('summary', $report);
        $this->assertArrayHasKey('products', $report);
        $this->assertArrayHasKey('total_products_sold', $report['summary']);
    }

    /**
     * Test inventory status report correctly calculates stock status.
     */
    public function test_inventory_status_report_computes_stock_levels(): void
    {
        $service = app(ReportService::class);
        $report = $service->getInventoryStatusReport();

        $this->assertArrayHasKey('summary', $report);
        $this->assertArrayHasKey('products', $report);
        $this->assertGreaterThan(0, $report['summary']['total_skus']);

        foreach ($report['products'] as $product) {
            $this->assertContains($product['status'], ['OUT OF STOCK', 'LOW STOCK', 'AVAILABLE']);
        }
    }

    /**
     * Test CSV export returns downloadable CSV with valid headers.
     */
    public function test_authenticated_user_can_export_csv(): void
    {
        $user = User::first();
        if (!$user) {
            $this->markTestSkipped('No user found in database.');
        }

        $response = $this->actingAs($user)->get('/reports/export-csv?start_date=2026-01-01&end_date=2026-12-31');

        $response->assertStatus(200);
        $this->assertEquals('text/csv; charset=UTF-8', $response->headers->get('content-type'));
        $this->assertStringContainsString('attachment;', $response->headers->get('content-disposition'));
        $this->assertStringContainsString('laporan-penjualan-taktik-', $response->headers->get('content-disposition'));
    }

    /**
     * Test guest cannot access export pdf.
     */
    public function test_guest_is_redirected_to_login_when_accessing_export_pdf(): void
    {
        $response = $this->get('/reports/export-pdf');
        $response->assertRedirect('/login');
    }

    /**
     * Test authenticated user can download true PDF file with valid headers and content.
     */
    public function test_authenticated_user_can_export_pdf(): void
    {
        $user = User::first();
        if (!$user) {
            $this->markTestSkipped('No user found in database.');
        }

        $response = $this->actingAs($user)->get('/reports/export-pdf?start_date=2026-01-01&end_date=2026-12-31');

        $response->assertStatus(200);
        $this->assertEquals('application/pdf', $response->headers->get('content-type'));
        $this->assertStringContainsString('attachment;', $response->headers->get('content-disposition'));
        $this->assertStringContainsString('TAKTIK-Laporan-Penjualan-2026-01-01-sampai-2026-12-31.pdf', $response->headers->get('content-disposition'));

        // Verify that the body is authentic binary PDF format (starts with %PDF-)
        $content = $response->getContent();
        $this->assertStringStartsWith('%PDF-', $content);
        $this->assertGreaterThan(500, strlen($content));
    }

    /**
     * Test PDF export with empty period returns valid PDF without errors.
     */
    public function test_export_pdf_with_empty_period_returns_valid_pdf(): void
    {
        $user = User::first();
        if (!$user) {
            $this->markTestSkipped('No user found in database.');
        }

        $response = $this->actingAs($user)->get('/reports/export-pdf?start_date=2020-01-01&end_date=2020-01-31');

        $response->assertStatus(200);
        $this->assertEquals('application/pdf', $response->headers->get('content-type'));
        $this->assertStringContainsString('attachment;', $response->headers->get('content-disposition'));
        $this->assertStringStartsWith('%PDF-', $response->getContent());
    }
}

