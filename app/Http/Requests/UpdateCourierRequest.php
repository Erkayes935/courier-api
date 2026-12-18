<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCourierRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $courierId = $this->route('courier')->id ?? $this->route('courier');

        return [
            'code' => ['sometimes', 'required', 'string', 'max:20', Rule::unique('couriers', 'code')->ignore($courierId)],
            'name' => ['sometimes', 'required', 'string', 'min:3', 'max:100'],
            'email' => ['sometimes', 'required', 'email', 'max:100', Rule::unique('couriers', 'email')->ignore($courierId)],
            'phone' => ['sometimes', 'required', 'string', 'regex:/^([0-9\s\-\+\(\)]*)$/', 'min:10', 'max:20', Rule::unique('couriers', 'phone')->ignore($courierId)],
            'vehicle_type' => ['sometimes', 'required', Rule::in(['motorcycle', 'car', 'van', 'truck'])],
            'license_plate' => ['nullable', 'string', 'max:15'],
            'level' => ['sometimes', 'required', 'integer', 'between:1,5'],
            'is_active' => ['sometimes', 'boolean'],
            'registered_at' => ['sometimes', 'date'],
        ];
    }
}
