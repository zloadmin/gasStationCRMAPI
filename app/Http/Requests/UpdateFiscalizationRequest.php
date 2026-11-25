<?php

namespace App\Http\Requests;

class UpdateFiscalizationRequest extends StoreFiscalizationRequest
{
    public function rules(): array
    {
        $rules = parent::rules();

        if ($this->isMethod('PATCH')) {
            foreach ($rules as $field => $constraints) {
                $rules[$field] = ['sometimes', ...$constraints];
            }
        }

        return $rules;
    }
}
