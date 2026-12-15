<?php

namespace App\Http\Requests;

use App\Models\Courier;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCourierRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }
    public function rules(): array
    {
        /** @var Courier|null $courier */
        $courier = $this->route('courier');
        $courierId = $courier?->id;

        return [
            'code' => ['sometimes', 'required', 'string', 'max:30', Rule::unique('couriers', 'code')->ignore($courierId)],
            'name' => ['sometimes', 'required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:120'],
            'vehicle_type' => ['nullable', 'string', 'in:motorcycle,van,truck'],
            'license_plate' => ['nullable', 'string', 'max:25'],
            'level' => ['sometimes', 'required', 'integer', 'between:1,5'],
            'is_active' => ['sometimes', 'boolean'],
            'registered_at' => ['nullable', 'date'],
        ];
    }
}
