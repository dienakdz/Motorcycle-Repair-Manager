<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Exceptions\DiscountLimitExceededException;
use App\Exceptions\WorkOrderNotOpenException;
use App\Http\Requests\WorkOrderLineStoreRequest;
use App\Http\Requests\WorkOrderLineUpdateRequest;
use App\Http\Resources\WorkOrderResource;
use App\Services\WorkOrderService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class WorkOrderLineController extends Controller
{
    public function __construct(
        private readonly WorkOrderService $workOrderService
    ) {
    }

    public function store(WorkOrderLineStoreRequest $request, int $id): JsonResponse
    {
        try {
            $workOrder = $this->workOrderService->addLine($id, $request->validated(), $request->user());
        } catch (ModelNotFoundException $e) {
            return $this->notFound('Work order');
        } catch (WorkOrderNotOpenException) {
            return $this->errorResponse(
                'WORK_ORDER_NOT_OPEN',
                'Work order is not editable.',
                Response::HTTP_CONFLICT
            );
        } catch (DiscountLimitExceededException) {
            return $this->errorResponse(
                'DISCOUNT_LIMIT_EXCEEDED',
                'Discount exceeds staff limit.',
                Response::HTTP_FORBIDDEN
            );
        }

        return (new WorkOrderResource($workOrder))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function update(WorkOrderLineUpdateRequest $request, int $id, int $lineId): JsonResponse
    {
        try {
            $workOrder = $this->workOrderService->updateLine($id, $lineId, $request->validated(), $request->user());
        } catch (ModelNotFoundException $e) {
            $model = $e->getModel();

            if ($model === null || $model === '') {
                return $this->notFound('Resource');
            }

            if (str_contains($model, 'WorkOrderLine')) {
                return $this->notFound('Work order line');
            }

            return $this->notFound('Work order');
        } catch (WorkOrderNotOpenException) {
            return $this->errorResponse(
                'WORK_ORDER_NOT_OPEN',
                'Work order is not editable.',
                Response::HTTP_CONFLICT
            );
        } catch (DiscountLimitExceededException) {
            return $this->errorResponse(
                'DISCOUNT_LIMIT_EXCEEDED',
                'Discount exceeds staff limit.',
                Response::HTTP_FORBIDDEN
            );
        }

        return (new WorkOrderResource($workOrder))->response();
    }

    public function destroy(int $id, int $lineId): JsonResponse
    {
        try {
            $workOrder = $this->workOrderService->deleteLine($id, $lineId);
        } catch (ModelNotFoundException $e) {
            $model = $e->getModel();

            if ($model === null || $model === '') {
                return $this->notFound('Resource');
            }

            if (str_contains($model, 'WorkOrderLine')) {
                return $this->notFound('Work order line');
            }

            return $this->notFound('Work order');
        } catch (WorkOrderNotOpenException) {
            return $this->errorResponse(
                'WORK_ORDER_NOT_OPEN',
                'Work order is not editable.',
                Response::HTTP_CONFLICT
            );
        }

        return (new WorkOrderResource($workOrder))->response();
    }
}
