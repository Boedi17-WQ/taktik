<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create();
    }

    public function test_guests_cannot_access_customers()
    {
        $this->get(route('customers.index'))->assertRedirect(route('login'));
    }

    public function test_users_can_view_customers()
    {
        Customer::factory(3)->create();

        $response = $this->actingAs($this->admin)->get(route('customers.index'));

        $response->assertStatus(200);
        $response->assertViewHas('customers');
    }

    public function test_users_can_create_customer()
    {
        $response = $this->actingAs($this->admin)->post(route('customers.store'), [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'phone' => '081234567890',
        ]);

        $response->assertRedirect(route('customers.index'));
        $this->assertDatabaseHas('customers', ['name' => 'Budi Santoso']);
    }

    public function test_customer_email_must_be_unique()
    {
        Customer::factory()->create(['email' => 'test@example.com']);

        $response = $this->actingAs($this->admin)->post(route('customers.store'), [
            'name' => 'User Lain',
            'email' => 'test@example.com',
        ]);

        $response->assertSessionHasErrors('email');
    }

    public function test_users_can_update_customer()
    {
        $customer = Customer::factory()->create(['name' => 'Lama']);

        $response = $this->actingAs($this->admin)->put(route('customers.update', $customer), [
            'name' => 'Baru',
            'email' => $customer->email,
        ]);

        $response->assertRedirect(route('customers.index'));
        $this->assertDatabaseHas('customers', ['id' => $customer->id, 'name' => 'Baru']);
    }

    public function test_users_can_delete_customer()
    {
        $customer = Customer::factory()->create();

        $response = $this->actingAs($this->admin)->delete(route('customers.destroy', $customer));

        $response->assertRedirect(route('customers.index'));
        $this->assertDatabaseMissing('customers', ['id' => $customer->id]);
    }

    public function test_customer_with_sales_cannot_be_deleted()
    {
        $customer = Customer::factory()->create();
        Sale::factory()->create([
            'customer_id' => $customer->id,
            'user_id' => $this->admin->id,
        ]);

        $response = $this->actingAs($this->admin)->delete(route('customers.destroy', $customer));

        $response->assertRedirect(route('customers.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('customers', ['id' => $customer->id]);
    }

    /*
    |--------------------------------------------------------------------------
    | Mandatory Test Matrix: Form Tambah dan Edit Pelanggan (Strict Validation)
    |--------------------------------------------------------------------------
    */

    public function test_customer_name_valid_examples_are_accepted(): void
    {
        $validNames = [
            'Bagas Pambudi',
            'Ahmad Fauzi',
            'Siti Nurhaliza',
        ];

        foreach ($validNames as $name) {
            $response = $this->actingAs($this->admin)->post(route('customers.store'), [
                'name' => $name,
            ]);

            $response->assertSessionHasNoErrors();
            $this->assertDatabaseHas('customers', ['name' => $name]);
        }
    }

    public function test_customer_name_cannot_be_empty(): void
    {
        $response = $this->actingAs($this->admin)->post(route('customers.store'), [
            'name' => '',
        ]);

        $response->assertSessionHasErrors(['name' => 'Nama lengkap wajib diisi.']);
    }

    public function test_customer_name_whitespace_only_is_rejected(): void
    {
        $response = $this->actingAs($this->admin)->post(route('customers.store'), [
            'name' => '     ',
        ]);

        $response->assertSessionHasErrors(['name' => 'Nama lengkap wajib diisi.']);
    }

    public function test_customer_name_with_numbers_is_rejected(): void
    {
        $invalidNames = ['Bagas123', '123456'];

        foreach ($invalidNames as $name) {
            $response = $this->actingAs($this->admin)->post(route('customers.store'), [
                'name' => $name,
            ]);

            $response->assertSessionHasErrors(['name' => 'Nama hanya boleh berisi huruf dan spasi.']);
        }
    }

    public function test_customer_name_with_symbols_is_rejected(): void
    {
        $invalidNames = ['Bagas@123', 'Bagas@Pambudi', 'Bagas-Pambudi', 'Bagas_Pambudi', 'Bagas!'];

        foreach ($invalidNames as $name) {
            $response = $this->actingAs($this->admin)->post(route('customers.store'), [
                'name' => $name,
            ]);

            $response->assertSessionHasErrors(['name' => 'Nama hanya boleh berisi huruf dan spasi.']);
        }
    }

    public function test_customer_name_30_characters_is_accepted(): void
    {
        $exact30Name = str_repeat('A', 30);

        $response = $this->actingAs($this->admin)->post(route('customers.store'), [
            'name' => $exact30Name,
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('customers', ['name' => $exact30Name]);
    }

    public function test_customer_name_31_characters_is_rejected(): void
    {
        $exceedingName = str_repeat('A', 31);

        $response = $this->actingAs($this->admin)->post(route('customers.store'), [
            'name' => $exceedingName,
        ]);

        $response->assertSessionHasErrors(['name' => 'Nama lengkap maksimal 30 karakter.']);
    }

    public function test_customer_name_excess_spaces_are_normalized(): void
    {
        $this->actingAs($this->admin)->post(route('customers.store'), [
            'name' => '  Bagas    Pambudi  ',
        ]);

        $this->assertDatabaseHas('customers', ['name' => 'Bagas Pambudi']);
    }

    public function test_customer_whatsapp_valid_numbers_are_accepted(): void
    {
        $validPhones = [
            'Satu' => '081234567890',
            'Dua' => '6281234567890',
        ];

        foreach ($validPhones as $label => $phone) {
            $response = $this->actingAs($this->admin)->post(route('customers.store'), [
                'name' => 'Pelanggan WA '.$label,
                'phone' => $phone,
            ]);

            $response->assertSessionHasNoErrors();
            $this->assertDatabaseHas('customers', [
                'name' => 'Pelanggan WA '.$label,
                'phone' => $phone,
            ]);
        }
    }

    public function test_customer_whatsapp_with_letters_is_rejected(): void
    {
        $response = $this->actingAs($this->admin)->post(route('customers.store'), [
            'name' => 'Pelanggan Huruf',
            'phone' => '08123abc',
        ]);

        $response->assertSessionHasErrors([
            'phone' => 'Nomor WhatsApp hanya boleh berisi angka.',
        ]);
    }

    public function test_customer_whatsapp_with_plus_symbol_is_rejected(): void
    {
        $response = $this->actingAs($this->admin)->post(route('customers.store'), [
            'name' => 'Pelanggan Plus',
            'phone' => '+6281234567890',
        ]);

        $response->assertSessionHasErrors([
            'phone' => 'Nomor WhatsApp hanya boleh berisi angka.',
        ]);
    }

    public function test_customer_whatsapp_with_hyphen_is_rejected(): void
    {
        $response = $this->actingAs($this->admin)->post(route('customers.store'), [
            'name' => 'Pelanggan Hyphen',
            'phone' => '08123-456789',
        ]);

        $response->assertSessionHasErrors([
            'phone' => 'Nomor WhatsApp hanya boleh berisi angka.',
        ]);
    }

    public function test_customer_whatsapp_with_space_is_rejected(): void
    {
        $response = $this->actingAs($this->admin)->post(route('customers.store'), [
            'name' => 'Pelanggan Spasi Telp',
            'phone' => '08123 456789',
        ]);

        $response->assertSessionHasErrors([
            'phone' => 'Nomor WhatsApp hanya boleh berisi angka.',
        ]);
    }

    public function test_customer_whatsapp_less_than_10_digits_is_rejected(): void
    {
        $response = $this->actingAs($this->admin)->post(route('customers.store'), [
            'name' => 'Pelanggan Pendek',
            'phone' => '0812345',
        ]);

        $response->assertSessionHasErrors([
            'phone' => 'Nomor WhatsApp harus terdiri dari 10–15 digit.',
        ]);
    }

    public function test_customer_whatsapp_more_than_15_digits_is_rejected(): void
    {
        $response = $this->actingAs($this->admin)->post(route('customers.store'), [
            'name' => 'Pelanggan Panjang',
            'phone' => '08123456789012345',
        ]);

        $response->assertSessionHasErrors([
            'phone' => 'Nomor WhatsApp harus terdiri dari 10–15 digit.',
        ]);
    }

    public function test_customer_whatsapp_empty_is_accepted(): void
    {
        $response = $this->actingAs($this->admin)->post(route('customers.store'), [
            'name' => 'Pelanggan Tanpa WA',
            'phone' => '',
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('customers', [
            'name' => 'Pelanggan Tanpa WA',
            'phone' => null,
        ]);
    }

    public function test_customer_email_valid_is_accepted(): void
    {
        $response = $this->actingAs($this->admin)->post(route('customers.store'), [
            'name' => 'Pelanggan Email',
            'email' => 'pelanggan@email.com',
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('customers', ['email' => 'pelanggan@email.com']);
    }

    public function test_customer_email_invalid_format_is_rejected(): void
    {
        $response = $this->actingAs($this->admin)->post(route('customers.store'), [
            'name' => 'Pelanggan Email Salah',
            'email' => 'email-salah',
        ]);

        $response->assertSessionHasErrors([
            'email' => 'Format email tidak valid.',
        ]);
    }

    public function test_customer_email_empty_is_accepted(): void
    {
        $response = $this->actingAs($this->admin)->post(route('customers.store'), [
            'name' => 'Pelanggan Tanpa Email',
            'email' => '',
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('customers', [
            'name' => 'Pelanggan Tanpa Email',
            'email' => null,
        ]);
    }

    public function test_customer_email_own_email_is_accepted_on_update(): void
    {
        $customer = Customer::factory()->create([
            'name' => 'Pelanggan Asli',
            'email' => 'pelanggan@email.com',
        ]);

        $response = $this->actingAs($this->admin)->put(route('customers.update', $customer), [
            'name' => 'Pelanggan Update',
            'email' => 'pelanggan@email.com',
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('customers', [
            'id' => $customer->id,
            'name' => 'Pelanggan Update',
            'email' => 'pelanggan@email.com',
        ]);
    }

    public function test_customer_address_normal_text_is_accepted(): void
    {
        $response = $this->actingAs($this->admin)->post(route('customers.store'), [
            'name' => 'Pelanggan Alamat',
            'address' => 'Jl. Melati No. 45 RT 02 RW 04, Kelurahan Sukamaju',
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('customers', [
            'name' => 'Pelanggan Alamat',
            'address' => 'Jl. Melati No. 45 RT 02 RW 04, Kelurahan Sukamaju',
        ]);
    }

    public function test_customer_address_exceeding_1000_chars_is_rejected(): void
    {
        $response = $this->actingAs($this->admin)->post(route('customers.store'), [
            'name' => 'Pelanggan Alamat Panjang',
            'address' => str_repeat('A', 1001),
        ]);

        $response->assertSessionHasErrors([
            'address' => 'Alamat terlalu panjang.',
        ]);
    }

    public function test_customer_address_whitespace_only_is_rejected(): void
    {
        $response = $this->actingAs($this->admin)->post(route('customers.store'), [
            'name' => 'Pelanggan Spasi Alamat',
            'address' => '          ',
        ]);

        $response->assertSessionHasErrors([
            'address' => 'Alamat tidak boleh hanya berupa spasi.',
        ]);
    }

    public function test_customer_address_empty_is_accepted(): void
    {
        $response = $this->actingAs($this->admin)->post(route('customers.store'), [
            'name' => 'Pelanggan Tanpa Alamat',
            'address' => '',
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('customers', [
            'name' => 'Pelanggan Tanpa Alamat',
            'address' => null,
        ]);
    }

    public function test_customer_update_whitespace_only_name_is_rejected(): void
    {
        $customer = Customer::factory()->create(['name' => 'Nama Awal']);

        $response = $this->actingAs($this->admin)->put(route('customers.update', $customer), [
            'name' => '    ',
        ]);

        $response->assertSessionHasErrors(['name' => 'Nama lengkap wajib diisi.']);
    }

    public function test_customer_update_whitespace_only_address_is_rejected(): void
    {
        $customer = Customer::factory()->create(['name' => 'Nama Awal']);

        $response = $this->actingAs($this->admin)->put(route('customers.update', $customer), [
            'name' => 'Nama Baru',
            'address' => '       ',
        ]);

        $response->assertSessionHasErrors(['address' => 'Alamat tidak boleh hanya berupa spasi.']);
    }

    public function test_customer_update_duplicate_email_from_another_customer_is_rejected(): void
    {
        Customer::factory()->create(['email' => 'ada@example.com']);
        $customer2 = Customer::factory()->create(['email' => 'kedua@example.com']);

        $response = $this->actingAs($this->admin)->put(route('customers.update', $customer2), [
            'name' => 'Nama Baru',
            'email' => 'ada@example.com',
        ]);

        $response->assertSessionHasErrors('email');
    }
}
