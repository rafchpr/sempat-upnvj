<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ClassScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'schedule_date' => ['required', 'date'],
            'start_time'    => ['required', 'date_format:H:i'],
            'building_id'   => ['required', 'exists:buildings,id'],
            'course_name'   => ['nullable', 'string', 'max:255'],
        ];
    }
}