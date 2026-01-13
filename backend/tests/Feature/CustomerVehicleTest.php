<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerVehicleTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_customer(): void
    {
        $response = $this->postJson('/api/customers', [
            'name' => 'Nguyen Van A',
            'phone' => '0909123456',
            'email' => 'a@example.com',
        ], $this->authHeader());

        $response->assertStatus(201)
            ->assertJsonFragment([
                'name' => 'Nguyen Van A',
                'phone' => '0909123456',
            ]);
    }

    public function test_can_create_vehicle_for_customer(): void
    {
        $customer = Customer::query()->create([
            'name' => 'Nguyen Van B',
            'phone' => '0909000111',
        ]);

        $response = $this->postJson('/api/vehicles', [
            'customer_id' => $customer->id,
            'plate' => '59a1 123.45',
            'brand' => 'Honda',
        ], $this->authHeader());

        $response->assertStatus(201)
            ->assertJsonFragment([
                'customer_id' => $customer->id,
                'plate' => '59A1123.45',
            ]);
    }

    public function test_search_by_phone_returns_customer(): void
    {
        Customer::query()->create([
            'name' => 'Nguyen Van C',
            'phone' => '0909555666',
        ]);

        $response = $this->getJson('/api/search?phone=0909', $this->authHeader());

        $response->assertStatus(200)
            ->assertJsonFragment([
                'phone' => '0909555666',
            ]);
    }

    public function test_search_by_plate_returns_vehicle(): void
    {
        $customer = Customer::query()->create([
            'name' => 'Nguyen Van D',
            'phone' => '0909444333',
        ]);

        Vehicle::query()->create([
            'customer_id' => $customer->id,
            'plate' => '59A112345',
            'brand' => 'Yamaha',
        ]);

        $response = $this->getJson('/api/search?plate=59a1 12345', $this->authHeader());

        $response->assertStatus(200)
            ->assertJsonFragment([
                'plate' => '59A112345',
            ]);
    }

    /**
     * @return array<string, string>
     */
    private function authHeader(): array
    {
        $user = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'ADMIN',
        ]);

        $token = auth('api')->login($user);

        return [
            'Authorization' => 'Bearer '.$token,
        ];
    }
}
