<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BookingListRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'search' => ['nullable', 'string'],
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
            'treatment_id' => ['nullable', 'integer', 'exists:treatments,id'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'is_cancelled' => ['nullable', 'boolean'],
            'sort_by' => ['nullable', 'in:start_date_time,end_date_time,patient_name,patient_email,patient_phone_number'],
            'sort_direction' => ['nullable', 'in:asc,desc'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ];
    }
}