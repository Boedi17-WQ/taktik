<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HeaderNavigationTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create([
            'name' => 'Admin System',
            'email' => 'admin@taktik.id',
            'role' => 'admin',
        ]);
    }

    public function test_header_renders_profile_dropdown_with_settings_and_help_links(): void
    {
        $response = $this->actingAs($this->user)->get(route('dashboard'));

        $response->assertStatus(200);
        // Header contains user identity
        $response->assertSee('Admin System');
        $response->assertSee('admin@taktik.id');
        // Dropdown contains Pengaturan Sistem & Pusat Bantuan
        $response->assertSee(route('settings.index'));
        $response->assertSee('Pengaturan Sistem');
        $response->assertSee(route('help.index'));
        $response->assertSee('Pusat Bantuan');
        $response->assertSee('Keluar dari Akun');
    }

    public function test_sidebar_does_not_contain_settings_and_help_navigation(): void
    {
        $response = $this->actingAs($this->user)->get(route('dashboard'));

        $response->assertStatus(200);
        // Sidebar nav items should not include Sistem section
        $response->assertDontSee('sidebar__section-label">Sistem', false);
        // Products, categories, sales, debts, reports should still be present
        $response->assertSee(route('products.index'));
        $response->assertSee(route('debts.index'));
        $response->assertSee(route('analytics.index'));
    }

    public function test_notification_service_aggregates_operational_alerts(): void
    {
        $category = Category::factory()->create();

        // 1. Create out of stock product
        Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Beras Raja 5kg',
            'stock' => 0,
            'minimum_stock' => 5,
            'is_active' => true,
        ]);

        // 2. Create pending debt sale
        Sale::factory()->create([
            'customer_id' => null,
            'user_id' => $this->user->id,
            'payment_status' => 'Pending',
            'total_amount' => 50000,
            'paid_amount' => 20000,
        ]);

        // 3. Create unverified product
        Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Gula Pasir 1kg',
            'stock' => 20,
            'minimum_stock' => 5,
            'verification_status' => 'PERLU_VERIFIKASI',
            'is_active' => true,
        ]);

        $service = app(NotificationService::class);
        $notifications = $service->getNotifications();

        $this->assertGreaterThanOrEqual(3, $notifications->count());
        $this->assertTrue($notifications->contains('id', 'stock-out'));
        $this->assertTrue($notifications->contains('id', 'debt-pending'));
        $this->assertTrue($notifications->contains('id', 'product-verify'));

        // View dashboard and assert notification alert text is rendered in the header popover
        $response = $this->actingAs($this->user)->get(route('dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Stok Produk Habis');
        $response->assertSee('Piutang Kasbon Belum Lunas');
        $response->assertSee('Verifikasi Data Produk');
    }
}
