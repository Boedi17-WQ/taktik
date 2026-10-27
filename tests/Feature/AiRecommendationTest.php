<?php

namespace Tests\Feature;

use App\DTOs\AiRecommendation;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use App\Services\AiRecommendationService;
use App\Services\BusinessContextService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AiRecommendationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        // Point to mysql umkm_bi database since php lacks pdo_sqlite
        config([
            'database.default' => 'mysql',
            'database.connections.mysql.database' => 'umkm_bi',
            'taktik.ai.api_key' => '',
            'taktik.ai.provider' => 'gemini',
        ]);
    }

    protected function getTestUser(): User
    {
        return User::first();
    }

    /**
     * Test 1: Unauthenticated user is redirected to login.
     */
    public function test_guest_cannot_access_recommendations()
    {
        $response = $this->get(route('recommendations.index'));
        $response->assertRedirect(route('login'));
    }

    /**
     * Test 2: Authenticated user can view recommendations page.
     */
    public function test_authenticated_user_can_view_recommendations_page()
    {
        $user = $this->getTestUser();
        $response = $this->actingAs($user)->get(route('recommendations.index'));
        
        $response->assertStatus(200);
        $response->assertSee('Rekomendasi Strategi AI');
        $response->assertSee('Ringkasan Data Aktual');
    }

    /**
     * Test 3: Business Context Service aggregates actual DB metrics without PII.
     */
    public function test_business_context_aggregates_from_actual_database()
    {
        $service = app(BusinessContextService::class);
        $context = $service->buildContext(Carbon::now()->subDays(29), Carbon::now(), '30 Hari Terakhir');

        $this->assertIsArray($context);
        $this->assertArrayHasKey('sales_summary', $context);
        $this->assertArrayHasKey('products_performance', $context);
        $this->assertArrayHasKey('inventory_status', $context);
        $this->assertArrayHasKey('phase7_findings', $context);
        $this->assertArrayHasKey('data_limitations', $context);

        // Verify no sensitive customer data is present
        $this->assertArrayNotHasKey('phone', $context['customer_overview']);
        $this->assertArrayNotHasKey('email', $context['customer_overview']);
        $this->assertArrayNotHasKey('address', $context['customer_overview']);
    }

    /**
     * Test 4: Input validation rejects invalid period parameter.
     */
    public function test_generate_requires_valid_period()
    {
        $user = $this->getTestUser();
        $response = $this->actingAs($user)->post(route('recommendations.generate'), [
            'period' => 'invalid_random_period'
        ]);

        $response->assertSessionHasErrors('period');
    }

    /**
     * Test 5: API Key is NEVER exposed in the rendered HTML.
     */
    public function test_api_key_is_never_exposed_in_frontend()
    {
        $secretKey = 'AIzaSySecretApiKeyDoNotExpose12345';
        config(['taktik.ai.api_key' => $secretKey]);

        $user = $this->getTestUser();
        $response = $this->actingAs($user)->get(route('recommendations.index'));

        $response->assertStatus(200);
        $response->assertDontSee($secretKey);
    }

    /**
     * Test 6: AI Recommendation Service parses mock HTTP response correctly.
     */
    public function test_ai_service_handles_successful_gemini_response()
    {
        config([
            'taktik.ai.provider' => 'gemini',
            'taktik.ai.api_key' => 'AIzaSyTestKeyMock',
            'taktik.ai.model' => 'gemini-2.0-flash',
        ]);

        $mockPayload = [
            'candidates' => [
                [
                    'content' => [
                        'parts' => [
                            [
                                'text' => json_encode([
                                    'summary' => 'Penjualan stabil dengan konsentrasi pada produk sembako utama.',
                                    'data_limitations' => [
                                        'Data penjualan baru memiliki 1 transaksi lunas.'
                                    ],
                                    'recommendations' => [
                                        [
                                            'title' => 'Segera Restock Produk Kritis',
                                            'category' => 'Stok & Pengadaan',
                                            'priority' => 'Tinggi',
                                            'problem_or_opportunity' => 'Produk habis memiliki permintaan namun stok kosong.',
                                            'data_evidence' => 'Stok 0 unit, batas minimum 11 unit.',
                                            'suggested_action' => 'Pesan 20 unit dari supplier langganan.',
                                            'risk_or_limitation_note' => 'Periksa masa kedaluwarsa sebelum memesan partai besar.'
                                        ]
                                    ]
                                ])
                            ]
                        ]
                    ]
                ]
            ]
        ];

        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::response($mockPayload, 200)
        ]);

        $service = app(AiRecommendationService::class);
        $context = app(BusinessContextService::class)->buildContext(Carbon::now()->subDays(29), Carbon::now(), '30 Hari Terakhir');

        $result = $service->generateRecommendations($context);

        $this->assertEquals('success', $result['status']);
        $this->assertCount(1, $result['data']['recommendations']);
        
        $rec = $result['data']['recommendations'][0];
        $this->assertInstanceOf(AiRecommendation::class, $rec);
        $this->assertEquals('Segera Restock Produk Kritis', $rec->title);
        $this->assertEquals('Tinggi', $rec->priority);
        $this->assertEquals('Stok 0 unit, batas minimum 11 unit.', $rec->data_evidence);
    }

    /**
     * Test 7: AI Service handles HTTP errors without crashing or making false claims.
     */
    public function test_ai_service_handles_api_quota_exhausted()
    {
        config([
            'taktik.ai.provider' => 'gemini',
            'taktik.ai.api_key' => 'AIzaSyTestKeyMock',
        ]);

        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::response([
                'error' => [
                    'code' => 429,
                    'message' => 'Resource has been exhausted (e.g. check quota).'
                ]
            ], 429)
        ]);

        $service = app(AiRecommendationService::class);
        $context = app(BusinessContextService::class)->buildContext(Carbon::now()->subDays(29), Carbon::now(), '30 Hari Terakhir');

        $result = $service->generateRecommendations($context);

        $this->assertEquals('error', $result['status']);
        $this->assertNull($result['data']);
        $this->assertStringContainsString('Batas kuota', $result['message']);
    }

    /**
     * Test 8: Unconfigured API key returns not_configured status gracefully.
     */
    public function test_ai_service_handles_unconfigured_api_key()
    {
        config(['taktik.ai.api_key' => '']);

        $service = app(AiRecommendationService::class);
        $context = app(BusinessContextService::class)->buildContext(Carbon::now()->subDays(29), Carbon::now(), '30 Hari Terakhir');

        $result = $service->generateRecommendations($context);

        $this->assertEquals('not_configured', $result['status']);
        $this->assertNull($result['data']);
        $this->assertStringContainsString('belum dikonfigurasi', $result['message']);
    }

    /**
     * Test 9: Recommendations do not mutate database records (sales or product stock).
     */
    public function test_recommendations_do_not_mutate_database()
    {
        config([
            'taktik.ai.provider' => 'gemini',
            'taktik.ai.api_key' => 'AIzaSyTestKeyMock',
        ]);

        $initialProductStocks = Product::pluck('stock', 'id')->toArray();
        $initialSalesCount = Sale::count();

        $mockPayload = [
            'candidates' => [
                [
                    'content' => [
                        'parts' => [
                            [
                                'text' => json_encode([
                                    'summary' => 'Evaluasi data.',
                                    'recommendations' => [
                                        [
                                            'title' => 'Cek Stok',
                                            'category' => 'Stok',
                                            'priority' => 'Sedang',
                                            'problem_or_opportunity' => 'Stok menipis.',
                                            'data_evidence' => 'Stok tersisa 5.',
                                            'suggested_action' => 'Restock 10 unit.',
                                            'risk_or_limitation_note' => 'Cek anggaran.'
                                        ]
                                    ]
                                ])
                            ]
                        ]
                    ]
                ]
            ]
        ];

        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::response($mockPayload, 200)
        ]);

        $service = app(AiRecommendationService::class);
        $context = app(BusinessContextService::class)->buildContext(Carbon::now()->subDays(29), Carbon::now(), '30 Hari Terakhir');
        $service->generateRecommendations($context);

        // Verify stocks and sales remain completely untouched
        $afterProductStocks = Product::pluck('stock', 'id')->toArray();
        $afterSalesCount = Sale::count();

        $this->assertEquals($initialProductStocks, $afterProductStocks);
        $this->assertEquals($initialSalesCount, $afterSalesCount);
    }
}
