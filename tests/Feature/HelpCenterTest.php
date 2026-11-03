<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HelpCenterTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create([
            'name' => 'Admin System',
            'email' => 'admin@umkm.ai',
            'role' => 'admin',
        ]);
    }

    /**
     * Test guest cannot access help page.
     */
    public function test_guest_cannot_access_help_page(): void
    {
        $response = $this->get(route('help.index'));

        $response->assertRedirect(route('login'));
    }

    /**
     * Test authenticated user can access help page.
     */
    public function test_authenticated_user_can_access_help_page(): void
    {
        $response = $this->actingAs($this->user)->get(route('help.index'));

        $response->assertStatus(200);
        $response->assertSee('Pusat Bantuan');
        $response->assertSee('Transaksi POS');
        $response->assertSee('Buku Kasbon');
        $response->assertSee('Daftar Pintasan Keyboard');
        $response->assertSee('F3');
        $response->assertSee('F4');
        $response->assertSee('F8');
        $response->assertViewHas('faqs');
        $response->assertViewHas('shortcuts');
    }

    /**
     * Test header and sidebar render help center link.
     */
    public function test_layout_renders_help_center_links(): void
    {
        $response = $this->actingAs($this->user)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee(route('help.index'));
        $response->assertSee('Pusat Bantuan');
    }
}
