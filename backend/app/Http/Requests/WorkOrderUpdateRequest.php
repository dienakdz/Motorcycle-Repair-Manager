<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class WorkOrderUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'branch_id' => ['sometimes', 'required', 'exists:branches,id'],
            'customer_id' => ['sometimes', 'required', 'exists:customers,id'],
            'vehicle_id' => ['sometimes', 'required', 'exists:vehicles,id'],
            'odometer' => ['nullable', 'integer'],
            'note' => ['nullable', 'string'],
            'status' => ['nullable', 'string', 'in:OPEN,PAID,CLOSED,CANCELLED'],
        ];
    }
}
