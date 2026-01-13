<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VehicleUpdateRequest extends FormRequest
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
            'customer_id' => ['required', 'exists:customers,id'],
            'plate' => [
                'required',
                'string',
                Rule::unique('vehicles', 'plate')->ignore($this->route('id')),
            ],
            'brand' => ['nullable', 'string'],
            'model' => ['nullable', 'string'],
            'year' => ['nullable', 'integer'],
            'color' => ['nullable', 'string'],
            'vin' => ['nullable', 'string'],
            'engine_no' => ['nullable', 'string'],
            'odometer' => ['nullable', 'numeric'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('plate')) {
            $this->merge([
                'plate' => $this->normalizePlate((string) $this->input('plate')),
            ]);
        }
    }

    private function normalizePlate(string $plate): string
    {
        $normalized = preg_replace('/\\s+/', '', trim($plate));

        return strtoupper((string) $normalized);
    }
}
