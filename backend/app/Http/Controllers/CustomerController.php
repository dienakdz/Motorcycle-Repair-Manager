<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\CustomerStoreRequest;
use App\Http\Requests\CustomerUpdateRequest;
use App\Http\Resources\CustomerResource;
use App\Models\Customer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CustomerController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Customer::query();

        if ($search = $request->query('q')) {
            $query->where(function ($q) use ($search): void {
                $q->where('name', 'like', '%'.$search.'%')
                    ->orWhere('email', 'like', '%'.$search.'%')
                    ->orWhere('phone', 'like', '%'.$search.'%');
            });
        }

        if ($phone = $request->query('phone')) {
            $query->where('phone', 'like', '%'.$phone.'%');
        }

        $perPage = (int) $request->query('per_page', 20);
        $perPage = max(1, min($perPage, 100));
        $paginator = $query->orderByDesc('created_at')->paginate($perPage)->withQueryString();

        return response()->json([
            'data' => CustomerResource::collection($paginator->items())->resolve(),
            'meta' => $this->paginationMeta($paginator),
        ]);
    }

    public function store(CustomerStoreRequest $request): JsonResponse
    {
        $customer = Customer::query()->create($request->validated());

        return (new CustomerResource($customer))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(int $id): JsonResponse
    {
        $customer = Customer::query()->find($id);

        if (! $customer) {
            return $this->notFound('Customer');
        }

        return (new CustomerResource($customer))->response();
    }

    public function update(CustomerUpdateRequest $request, int $id): JsonResponse
    {
        $customer = Customer::query()->find($id);

        if (! $customer) {
            return $this->notFound('Customer');
        }

        $customer->fill($request->validated());
        $customer->save();

        return (new CustomerResource($customer))->response();
    }
}
