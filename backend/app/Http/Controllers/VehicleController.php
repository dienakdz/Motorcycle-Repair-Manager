<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\VehicleStoreRequest;
use App\Http\Requests\VehicleUpdateRequest;
use App\Http\Resources\VehicleResource;
use App\Models\Vehicle;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VehicleController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Vehicle::query()->with('customer');

        if ($search = $request->query('q')) {
            $query->where(function ($q) use ($search): void {
                $q->where('plate', 'like', '%'.$search.'%')
                    ->orWhere('brand', 'like', '%'.$search.'%')
                    ->orWhere('model', 'like', '%'.$search.'%');
            });
        }

        if ($plate = $request->query('plate')) {
            $query->where('plate', $this->normalizePlate($plate));
        }

        $perPage = (int) $request->query('per_page', 20);
        $perPage = max(1, min($perPage, 100));

        $paginator = $query->orderByDesc('created_at')->paginate($perPage)->withQueryString();

        return response()->json([
            'data' => VehicleResource::collection($paginator->items())->resolve(),
            'meta' => $this->paginationMeta($paginator),
        ]);
    }

    public function store(VehicleStoreRequest $request): JsonResponse
    {
        $data = $request->validated();

        $vehicle = Vehicle::query()->create($data);

        return (new VehicleResource($vehicle))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(int $id): JsonResponse
    {
        $vehicle = Vehicle::query()->find($id);

        if (! $vehicle) {
            return $this->notFound('Vehicle');
        }

        return (new VehicleResource($vehicle))->response();
    }

    public function update(VehicleUpdateRequest $request, int $id): JsonResponse
    {
        $vehicle = Vehicle::query()->find($id);

        if (! $vehicle) {
            return $this->notFound('Vehicle');
        }

        $vehicle->fill($request->validated());
        $vehicle->save();

        return (new VehicleResource($vehicle))->response();
    }

    private function normalizePlate(string $plate): string
    {
        $normalized = preg_replace('/\\s+/', '', trim($plate));

        return strtoupper((string) $normalized);
    }
}
