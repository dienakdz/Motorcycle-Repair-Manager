<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class WorkOrderLineUpdateRequest extends FormRequest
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
            'type' => ['sometimes', 'required', Rule::in(['SERVICE', 'PART'])],
            'service_id' => ['nullable', 'exists:services,id', 'prohibited_if:type,PART'],
            'part_id' => ['required_if:type,PART', 'nullable', 'exists:parts,id', 'prohibited_if:type,SERVICE'],
            'name_snapshot' => ['sometimes', 'required', 'string'],
            'unit_price' => ['sometimes', 'required', 'numeric'],
            'qty' => ['sometimes', 'required', 'numeric', 'min:0'],
            'discount_type' => ['sometimes', 'required', Rule::in(['PERCENT', 'AMOUNT'])],
            'discount_value' => ['sometimes', 'required', 'numeric', 'min:0'],
            'tax_rate' => ['nullable', 'numeric', 'min:0'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $type = $this->input('type');

        if ($type === 'SERVICE') {
            $this->merge(['part_id' => null]);
        }

        if ($type === 'PART') {
            $this->merge(['service_id' => null]);
        }
    }
}
