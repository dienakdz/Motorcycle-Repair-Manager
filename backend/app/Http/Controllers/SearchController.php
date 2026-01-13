<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Resources\CustomerResource;
use App\Http\Resources\VehicleResource;
use App\Models\Customer;
use App\Models\Vehicle;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class SearchController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $phone = $request->query('phone');
        $plateRaw = $request->query('plate');
        $plate = $plateRaw ? $this->normalizePlate($plateRaw) : null;

        $customersQuery = Customer::query();
        if ($phone) {
            $customersQuery->where('phone', 'like', '%'.$phone.'%');
        }
        if ($plate) {
            $customersQuery->whereHas('vehicles', function ($q) use ($plate): void {
                $q->where('plate', $plate);
            });
        }
        $customers = $customersQuery->limit(10)->get();

        $vehiclesQuery = Vehicle::query()->with('customer');
        if ($plate) {
            $vehiclesQuery->where('plate', $plate);
        }
        if ($phone) {
            $vehiclesQuery->whereHas('customer', function ($q) use ($phone): void {
                $q->where('phone', 'like', '%'.$phone.'%');
            });
        }
        $vehicles = $vehiclesQuery->limit(10)->get();

        $recentWorkOrders = $this->recentWorkOrders($customers, $vehicles);

        return response()->json([
            'customers' => CustomerResource::collection($customers),
            'vehicles' => VehicleResource::collection($vehicles),
            'recent_work_orders' => $recentWorkOrders,
        ]);
    }

    private function normalizePlate(string $plate): string
    {
        $normalized = preg_replace('/\\s+/', '', trim($plate));

        return strtoupper((string) $normalized);
    }

    /**
     * @param Collection<int, \App\Models\Customer> $customers
     * @param Collection<int, \App\Models\Vehicle> $vehicles
     * @return Collection<int, array<string, mixed>>
     */
    private function recentWorkOrders(Collection $customers, Collection $vehicles): Collection
    {
        $customerIds = $customers->pluck('id')->filter()->values();
        $vehicleIds = $vehicles->pluck('id')->filter()->values();

        if ($customerIds->isEmpty() && $vehicleIds->isEmpty()) {
            return collect();
        }

        $query = DB::table('work_orders')
            ->select('id', 'code', 'branch_id', 'customer_id', 'vehicle_id', 'status', 'created_at')
            ->orderByDesc('created_at')
            ->limit(10);

        $query->where(function ($q) use ($customerIds, $vehicleIds): void {
            if ($customerIds->isNotEmpty()) {
                $q->whereIn('customer_id', $customerIds);
            }

            if ($vehicleIds->isNotEmpty()) {
                $method = $customerIds->isNotEmpty() ? 'orWhereIn' : 'whereIn';
                $q->{$method}('vehicle_id', $vehicleIds);
            }
        });

        return $query->get();
    }
}
