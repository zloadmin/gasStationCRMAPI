<?php

namespace App\Http\Requests;

use App\Enums\PaymentType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class StoreFuelArrivalRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'date' => ['required', 'date'],
            'service_id' => ['required', 'integer', 'exists:services,id'],

            'quantity_kg' => ['required', 'numeric', 'gt:0'],
            'volume_liters' => ['required', 'numeric', 'gt:0'],
            'total_price' => ['required', 'numeric', 'gte:0'],

            'payment_type' => ['required', Rule::in(PaymentType::values())],
            'transportation_costs' => ['sometimes', 'numeric', 'min:0'],

        ];
    }
}
