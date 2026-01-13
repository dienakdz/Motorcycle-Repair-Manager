<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\WorkOrderStoreRequest;
use App\Http\Requests\WorkOrderUpdateRequest;
use App\Http\Resources\WorkOrderResource;
use App\Models\WorkOrder;
use App\Services\WorkOrderService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class WorkOrderController extends Controller
{
    public function __construct(
        private readonly WorkOrderService $workOrderService
    ) {
    }

    public function index(Request $request): JsonResponse
    {
        $query = WorkOrder::query()->with(['customer', 'vehicle']);

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        if ($from = $request->query('from')) {
            $query->whereDate('created_at', '>=', $from);
        }

        if ($to = $request->query('to')) {
            $query->whereDate('created_at', '<=', $to);
        }

        if ($search = $request->query('q')) {
            $query->where(function ($q) use ($search): void {
                $q->where('code', 'like', '%'.$search.'%')
                    ->orWhereHas('customer', function ($customerQuery) use ($search): void {
                        $customerQuery->where('name', 'like', '%'.$search.'%')
                            ->orWhere('phone', 'like', '%'.$search.'%');
                    })
                    ->orWhereHas('vehicle', function ($vehicleQuery) use ($search): void {
                        $vehicleQuery->where('plate', 'like', '%'.$search.'%');
                    });
            });
        }

        $perPage = (int) $request->query('per_page', 20);
        $perPage = max(1, min($perPage, 100));

        $paginator = $query->orderByDesc('created_at')->paginate($perPage)->withQueryString();

        return response()->json([
            'data' => WorkOrderResource::collection($paginator->items())->resolve(),
            'meta' => $this->paginationMeta($paginator),
        ]);
    }

    public function store(WorkOrderStoreRequest $request): JsonResponse
    {
        $workOrder = $this->workOrderService->create($request->validated(), $request->user());

        return (new WorkOrderResource($workOrder))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(int $id): JsonResponse
    {
        $workOrder = WorkOrder::query()
            ->with(['customer', 'vehicle', 'lines'])
            ->find($id);

        if (! $workOrder) {
            return $this->notFound('Work order');
        }

        return (new WorkOrderResource($workOrder))->response();
    }

    public function update(WorkOrderUpdateRequest $request, int $id): JsonResponse
    {
        $workOrder = WorkOrder::query()->find($id);

        if (! $workOrder) {
            return $this->notFound('Work order');
        }

        if ($workOrder->status !== 'OPEN') {
            return $this->errorResponse(
                'WORK_ORDER_NOT_OPEN',
                'Work order is not editable.',
                Response::HTTP_CONFLICT
            );
        }

        $data = $request->validated();
        $newStatus = $data['status'] ?? $workOrder->status;

        if ($newStatus !== $workOrder->status) {
            if ($workOrder->status === 'OPEN' && $newStatus === 'CANCELLED') {
                $data['status'] = 'CANCELLED';
            } else {
                return $this->errorResponse(
                    'INVALID_STATUS_TRANSITION',
                    'Status transition not allowed.',
                    Response::HTTP_CONFLICT
                );
            }
        }

        $workOrder = $this->workOrderService->update($workOrder, $data);

        return (new WorkOrderResource($workOrder))->response();
    }
}
