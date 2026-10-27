<?php

namespace Tests\Feature;

use App\Models\Customer;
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
}
