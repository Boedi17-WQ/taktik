<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login()
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_login_screen_can_be_rendered()
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('images/branding/taktik-logo-for-light-bg.png');
        $response->assertSee('WELCOME BACK!');
        $response->assertSee('Kelola penjualan, pantau perkembangan bisnis');
        $response->assertSee('Sistem Analisis Penjualan &amp; Rekomendasi Strategi Bisnis UMKM', false);
        $response->assertSee('clip-path: polygon(0 0, 52% 0, 32% 100%, 0 100%)', false);
        $response->assertSee('Login');
        $response->assertSee('Masuk ke TAKTIK');
        $response->assertSee('placeholder="admin@umkm.ai"', false);
        $response->assertSee('placeholder="password"', false);
    }

    public function test_users_can_authenticate_using_the_login_screen()
    {
        $user = User::factory()->create([
            'password' => bcrypt('password'),
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect('/dashboard');
    }

    public function test_users_can_not_authenticate_with_invalid_password()
    {
        $user = User::factory()->create([
            'password' => bcrypt('correct-password'),
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors([
            'email' => 'Email atau password yang Anda masukkan tidak sesuai.',
        ]);
    }

    public function test_login_fails_when_email_is_empty()
    {
        $response = $this->post('/login', [
            'email' => '',
            'password' => 'secret123',
        ]);

        $response->assertSessionHasErrors([
            'email' => 'Email wajib diisi.',
        ]);
    }

    public function test_login_fails_when_password_is_empty()
    {
        $response = $this->post('/login', [
            'email' => 'admin@umkm.ai',
            'password' => '',
        ]);

        $response->assertSessionHasErrors([
            'password' => 'Password wajib diisi.',
        ]);
    }

    public function test_login_fails_when_email_format_is_invalid()
    {
        $response = $this->post('/login', [
            'email' => 'bukan-format-email',
            'password' => 'secret123',
        ]);

        $response->assertSessionHasErrors([
            'email' => 'Format email tidak valid.',
        ]);
    }

    public function test_authenticated_users_are_redirected_away_from_login()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/login');
        $response->assertRedirect('/dashboard');
    }

    public function test_authenticated_users_can_logout()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/login');
    }

    public function test_old_email_is_preserved_when_authentication_fails()
    {
        $response = $this->from('/login')->post('/login', [
            'email' => 'keepthis@umkm.ai',
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasInput('email', 'keepthis@umkm.ai');
        $response->assertSessionMissing('password');
    }
}
