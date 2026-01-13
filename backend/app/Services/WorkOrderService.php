<?php

declare(strict_types=1);

namespace App\Services;

use App\Exceptions\DiscountLimitExceededException;
use App\Exceptions\WorkOrderNotOpenException;
use App\Models\WorkOrder;
use App\Models\WorkOrderLine;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class WorkOrderService
{
    public function create(array $data, User $user): WorkOrder
    {
        $workOrder = WorkOrder::query()->create([
            'code' => $this->generateCode(),
            'branch_id' => $data['branch_id'],
            'customer_id' => $data['customer_id'],
            'vehicle_id' => $data['vehicle_id'],
            'status' => 'OPEN',
            'odometer' => $data['odometer'] ?? null,
            'note' => $data['note'] ?? null,
            'created_by' => $user->id,
            'subtotal' => 0,
            'discount_total' => 0,
            'tax_total' => 0,
            'total' => 0,
        ]);

        return $workOrder->fresh(['customer', 'vehicle', 'lines']);
    }

    public function update(WorkOrder $workOrder, array $data): WorkOrder
    {
        $workOrder->fill($data);
        $workOrder->save();

        return $workOrder->fresh(['customer', 'vehicle', 'lines']);
    }

    /**
     * @throws WorkOrderNotOpenException
     * @throws DiscountLimitExceededException
     */
    public function addLine(int $workOrderId, array $data, User $user): WorkOrder
    {
        return DB::transaction(function () use ($workOrderId, $data, $user): WorkOrder {
            $workOrder = WorkOrder::query()
                ->with('lines')
                ->lockForUpdate()
                ->find($workOrderId);

            if (! $workOrder) {
                throw (new ModelNotFoundException())->setModel(WorkOrder::class, [$workOrderId]);
            }

            $this->assertEditable($workOrder);

            $lineValues = $this->calculateLineValues($data, $user);

            WorkOrderLine::query()->create(array_merge($data, $lineValues, [
                'work_order_id' => $workOrder->id,
                'tax_rate' => $data['tax_rate'] ?? 0,
            ]));

            $this->recalculateTotals($workOrder);

            return $workOrder->fresh(['customer', 'vehicle', 'lines']);
        });
    }

    /**
     * @throws WorkOrderNotOpenException
     * @throws DiscountLimitExceededException
     */
    public function updateLine(int $workOrderId, int $lineId, array $data, User $user): WorkOrder
    {
        return DB::transaction(function () use ($workOrderId, $lineId, $data, $user): WorkOrder {
            $workOrder = WorkOrder::query()
                ->with('lines')
                ->lockForUpdate()
                ->find($workOrderId);

            if (! $workOrder) {
                throw (new ModelNotFoundException())->setModel(WorkOrder::class, [$workOrderId]);
            }

            $line = $workOrder->lines->firstWhere('id', $lineId);
            if (! $line) {
                throw (new ModelNotFoundException())->setModel(WorkOrderLine::class, [$lineId]);
            }

            $this->assertEditable($workOrder);

            $merged = array_merge($line->only([
                'qty',
                'unit_price',
                'discount_type',
                'discount_value',
                'tax_rate',
            ]), $data);
            $lineValues = $this->calculateLineValues($merged, $user);

            $line->fill(array_merge($data, $lineValues, [
                'tax_rate' => $data['tax_rate'] ?? $line->tax_rate ?? 0,
            ]));
            $line->save();

            $this->recalculateTotals($workOrder);

            return $workOrder->fresh(['customer', 'vehicle', 'lines']);
        });
    }

    /**
     * @throws WorkOrderNotOpenException
     */
    public function deleteLine(int $workOrderId, int $lineId): WorkOrder
    {
        return DB::transaction(function () use ($workOrderId, $lineId): WorkOrder {
            $workOrder = WorkOrder::query()
                ->with('lines')
                ->lockForUpdate()
                ->find($workOrderId);

            if (! $workOrder) {
                throw (new ModelNotFoundException())->setModel(WorkOrder::class, [$workOrderId]);
            }

            $line = $workOrder->lines->firstWhere('id', $lineId);
            if (! $line) {
                throw (new ModelNotFoundException())->setModel(WorkOrderLine::class, [$lineId]);
            }

            $this->assertEditable($workOrder);

            $line->delete();

            $this->recalculateTotals($workOrder);

            return $workOrder->fresh(['customer', 'vehicle', 'lines']);
        });
    }

    /**
     * @throws WorkOrderNotOpenException
     * @throws DiscountLimitExceededException
     */
    public function calculateLineValues(array $data, User $user): array
    {
        $qty = (float) ($data['qty'] ?? 0);
        $unitPrice = (float) ($data['unit_price'] ?? 0);
        $discountType = strtoupper((string) ($data['discount_type'] ?? 'PERCENT'));
        $discountValue = (float) ($data['discount_value'] ?? 0);
        $taxRate = (float) ($data['tax_rate'] ?? 0);

        $gross = round($qty * $unitPrice, 2);

        $this->enforceDiscountLimit($user, $gross, $discountType, $discountValue);

        if ($discountType === 'PERCENT') {
            $discountAmount = round($gross * ($discountValue / 100), 2);
        } else {
            $discountAmount = round($discountValue, 2);
        }

        if ($discountAmount > $gross) {
            $discountAmount = $gross;
        }

        $net = round($gross - $discountAmount, 2);
        $taxAmount = round($net * ($taxRate / 100), 2);
        $lineTotal = round($net + $taxAmount, 2);

        return [
            'discount_amount' => $discountAmount,
            'tax_amount' => $taxAmount,
            'line_total' => $lineTotal,
        ];
    }

    /**
     * @throws DiscountLimitExceededException
     */
    private function enforceDiscountLimit(User $user, float $gross, string $discountType, float $discountValue): void
    {
        if (strtoupper((string) $user->role) !== 'STAFF') {
            return;
        }

        $maxPercent = $this->maxDiscountPercent();
        $percentValue = 0.0;

        if ($gross <= 0) {
            $percentValue = 0;
        } elseif ($discountType === 'PERCENT') {
            $percentValue = $discountValue;
        } else {
            $percentValue = ($discountValue / $gross) * 100;
        }

        if ($percentValue > $maxPercent) {
            throw new DiscountLimitExceededException();
        }
    }

    private function recalculateTotals(WorkOrder $workOrder): void
    {
        $workOrder->load('lines');

        $subtotal = 0;
        $discountTotal = 0;
        $taxTotal = 0;

        foreach ($workOrder->lines as $line) {
            $lineSubtotal = round((float) $line->qty * (float) $line->unit_price, 2);
            $subtotal += $lineSubtotal;
            $discountTotal += (float) $line->discount_amount;
            $taxTotal += (float) $line->tax_amount;
        }

        $workOrder->subtotal = round($subtotal, 2);
        $workOrder->discount_total = round($discountTotal, 2);
        $workOrder->tax_total = round($taxTotal, 2);
        $workOrder->total = round($workOrder->subtotal - $workOrder->discount_total + $workOrder->tax_total, 2);
        $workOrder->save();
    }

    private function assertEditable(WorkOrder $workOrder): void
    {
        if ($workOrder->status !== 'OPEN') {
            throw new WorkOrderNotOpenException();
        }
    }

    private function generateCode(): string
    {
        return 'WO-'.Str::upper(Str::random(8));
    }

    private function maxDiscountPercent(): float
    {
        $value = DB::table('settings')->where('key', 'max_discount_percent')->value('value');

        return (float) ($value ?? 10);
    }
}
