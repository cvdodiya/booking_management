<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'treatment_id' => ['required', 'exists:treatments,id'],
            'doctor_id' => ['nullable', 'exists:users,id'],
            'start_date_time' => ['required', 'date', 'after:now'],
            'patient_name' => ['required', 'string', 'max:255'],
            'patient_email' => ['required', 'email', 'max:255'],
            'patient_phone_number' => ['required', 'string', 'max:30'],
        ];
    }
}