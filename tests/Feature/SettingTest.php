<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SettingTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create([
            'name' => 'Admin System',
            'email' => 'admin@umkm.ai',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);
    }

    /**
     * Test guest cannot access settings page.
     */
    public function test_guest_cannot_access_settings_page(): void
    {
        $response = $this->get(route('settings.index'));

        $response->assertRedirect(route('login'));
    }

    /**
     * Test authenticated user can access settings page.
     */
    public function test_authenticated_user_can_access_settings_page(): void
    {
        Setting::set('store_name', 'Toko Berkah Sejahtera', 'store');

        $response = $this->actingAs($this->user)->get(route('settings.index'));

        $response->assertStatus(200);
        $response->assertSee('Pengaturan Sistem');
        $response->assertSee('Toko Berkah Sejahtera');
        $response->assertSee('Profil Toko');
        $response->assertSee('Preferensi Kasir');
        $response->assertSee('Keamanan');
        $response->assertSee('Informasi Sistem');
    }

    /**
     * Test user can update store profile and receipt footer.
     */
    public function test_user_can_update_store_profile(): void
    {
        $payload = [
            'store_name' => 'Toko Sembako Maju Jaya',
            'store_phone' => '0899-8877-6655',
            'store_address' => 'Jl. Kaliurang KM 9, Sleman',
            'receipt_footer' => 'Terima kasih telah berbelanja di Maju Jaya.',
        ];

        $response = $this->actingAs($this->user)->put(route('settings.store.update'), $payload);

        $response->assertRedirect(route('settings.index'));
        $response->assertSessionHas('success');

        $this->assertEquals('Toko Sembako Maju Jaya', Setting::get('store_name'));
        $this->assertEquals('0899-8877-6655', Setting::get('store_phone'));
        $this->assertEquals('Jl. Kaliurang KM 9, Sleman', Setting::get('store_address'));
        $this->assertEquals('Terima kasih telah berbelanja di Maju Jaya.', Setting::get('receipt_footer'));
    }

    /**
     * Test user can update operational and cashier preferences.
     */
    public function test_user_can_update_preferences(): void
    {
        $payload = [
            'default_payment_method' => 'QRIS',
            'default_min_stock' => 10,
            'debt_due_days' => 21,
        ];

        $response = $this->actingAs($this->user)->put(route('settings.preferences.update'), $payload);

        $response->assertRedirect(route('settings.index'));
        $response->assertSessionHas('success');

        $this->assertEquals('QRIS', Setting::get('default_payment_method'));
        $this->assertEquals('10', Setting::get('default_min_stock'));
        $this->assertEquals('21', Setting::get('debt_due_days'));
    }

    /**
     * Test user can update personal profile.
     */
    public function test_user_can_update_profile(): void
    {
        $payload = [
            'name' => 'Supervisor Toko',
            'email' => 'spv@umkm.ai',
        ];

        $response = $this->actingAs($this->user)->put(route('settings.profile.update'), $payload);

        $response->assertRedirect(route('settings.index'));
        $response->assertSessionHas('success');

        $this->user->refresh();
        $this->assertEquals('Supervisor Toko', $this->user->name);
        $this->assertEquals('spv@umkm.ai', $this->user->email);
    }

    /**
     * Test user can update password with valid current password.
     */
    public function test_user_can_update_password(): void
    {
        $payload = [
            'current_password' => 'password123',
            'password' => 'newpassword456',
            'password_confirmation' => 'newpassword456',
        ];

        $response = $this->actingAs($this->user)->put(route('settings.password.update'), $payload);

        $response->assertRedirect(route('settings.index'));
        $response->assertSessionHas('success');

        $this->user->refresh();
        $this->assertTrue(Hash::check('newpassword456', $this->user->password));
    }

    /**
     * Test user cannot update password with incorrect current password.
     */
    public function test_user_cannot_update_password_with_wrong_current_password(): void
    {
        $payload = [
            'current_password' => 'wrongpassword',
            'password' => 'newpassword456',
            'password_confirmation' => 'newpassword456',
        ];

        $response = $this->actingAs($this->user)->put(route('settings.password.update'), $payload);

        $response->assertSessionHasErrors(['current_password']);
        $this->user->refresh();
        $this->assertTrue(Hash::check('password123', $this->user->password));
    }

    /**
     * Test user can trigger cache clearing.
     */
    public function test_user_can_clear_cache(): void
    {
        $response = $this->actingAs($this->user)->post(route('settings.clear-cache'));

        $response->assertRedirect(route('settings.index'));
        $response->assertSessionHas('success');
    }
}
