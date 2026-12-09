<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTravelProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'origin_area_id' => ['required', 'exists:origin_areas,id'],
            'vehicle_mode' => ['required', 'in:motor,mobil'],
            'buffer_minutes' => ['nullable', 'integer', 'min:5', 'max:60'],
        ];
    }
}
