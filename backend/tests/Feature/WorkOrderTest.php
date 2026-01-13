<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Customer;
use App\Models\Part;
use App\Models\Service;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\WorkOrder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class WorkOrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_work_order(): void
    {
        $data = $this->baselineData();

        $response = $this->postJson('/api/work-orders', [
            'branch_id' => $data['branch']->id,
            'customer_id' => $data['customer']->id,
            'vehicle_id' => $data['vehicle']->id,
            'note' => 'Noise on wheel',
        ], $this->authHeader());

        $response->assertStatus(201)
            ->assertJsonFragment([
                'status' => 'OPEN',
                'subtotal' => '0.00',
                'discount_total' => '0.00',
                'tax_total' => '0.00',
                'total' => '0.00',
            ]);
    }

    public function test_add_service_line_updates_totals(): void
    {
        $data = $this->baselineData();
        $workOrder = $this->createWorkOrder($data);

        $response = $this->postJson("/api/work-orders/{$workOrder->id}/lines", [
            'type' => 'SERVICE',
            'service_id' => $data['service']->id,
            'name_snapshot' => 'Oil change',
            'unit_price' => 100000,
            'qty' => 1,
            'discount_type' => 'PERCENT',
            'discount_value' => 10,
            'tax_rate' => 0,
        ], $this->authHeader());

        $response->assertStatus(201)
            ->assertJsonFragment([
                'subtotal' => '100000.00',
                'discount_total' => '10000.00',
                'total' => '90000.00',
            ]);
    }

    public function test_add_part_line_updates_totals(): void
    {
        $data = $this->baselineData();
        $workOrder = $this->createWorkOrder($data);

        $response = $this->postJson("/api/work-orders/{$workOrder->id}/lines", [
            'type' => 'PART',
            'part_id' => $data['part']->id,
            'name_snapshot' => 'Brake pad',
            'unit_price' => 50000,
            'qty' => 2,
            'discount_type' => 'AMOUNT',
            'discount_value' => 5000,
            'tax_rate' => 0,
        ], $this->authHeader());

        $response->assertStatus(201)
            ->assertJsonFragment([
                'subtotal' => '100000.00',
                'discount_total' => '5000.00',
                'total' => '95000.00',
            ]);
    }

    public function test_staff_cannot_exceed_discount_limit(): void
    {
        $data = $this->baselineData();
        $workOrder = $this->createWorkOrder($data);

        DB::table('settings')->updateOrInsert(
            ['key' => 'max_discount_percent'],
            ['value' => '10', 'type' => 'integer']
        );

        $staffHeader = $this->authHeader('STAFF');

        $response = $this->postJson("/api/work-orders/{$workOrder->id}/lines", [
            'type' => 'SERVICE',
            'service_id' => $data['service']->id,
            'name_snapshot' => 'Service',
            'unit_price' => 100000,
            'qty' => 1,
            'discount_type' => 'PERCENT',
            'discount_value' => 20,
        ], $staffHeader);

        $response->assertStatus(403)
            ->assertJsonFragment([
                'code' => 'DISCOUNT_LIMIT_EXCEEDED',
            ]);
    }

    public function test_cannot_edit_lines_when_not_open(): void
    {
        $data = $this->baselineData();
        $workOrder = $this->createWorkOrder($data);
        $workOrder->status = 'PAID';
        $workOrder->save();

        $response = $this->postJson("/api/work-orders/{$workOrder->id}/lines", [
            'type' => 'SERVICE',
            'service_id' => $data['service']->id,
            'name_snapshot' => 'Service',
            'unit_price' => 100000,
            'qty' => 1,
            'discount_type' => 'PERCENT',
            'discount_value' => 0,
        ], $this->authHeader());

        $response->assertStatus(409)
            ->assertJsonFragment([
                'code' => 'WORK_ORDER_NOT_OPEN',
            ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function baselineData(): array
    {
        $branch = Branch::query()->create([
            'name' => 'Main',
        ]);

        $customer = Customer::query()->create([
            'name' => 'Customer X',
            'phone' => '0909000000',
        ]);

        $vehicle = Vehicle::query()->create([
            'customer_id' => $customer->id,
            'plate' => '59A112345',
        ]);

        $service = Service::query()->create([
            'name' => 'Oil change',
            'default_price' => 100000,
            'active' => true,
        ]);

        $part = Part::query()->create([
            'name' => 'Brake pad',
            'default_price' => 50000,
            'active' => true,
        ]);

        return compact('branch', 'customer', 'vehicle', 'service', 'part');
    }

    private function createWorkOrder(array $data): WorkOrder
    {
        return WorkOrder::query()->create([
            'code' => 'WO-TEST',
            'branch_id' => $data['branch']->id,
            'customer_id' => $data['customer']->id,
            'vehicle_id' => $data['vehicle']->id,
            'status' => 'OPEN',
            'subtotal' => 0,
            'discount_total' => 0,
            'tax_total' => 0,
            'total' => 0,
        ]);
    }

    /**
     * @return array<string, string>
     */
    private function authHeader(string $role = 'ADMIN'): array
    {
        $user = User::factory()->create([
            'email' => uniqid('user', true).'@example.com',
            'password' => bcrypt('password'),
            'role' => $role,
        ]);

        $token = auth('api')->login($user);

        return [
            'Authorization' => 'Bearer '.$token,
        ];
    }
}
