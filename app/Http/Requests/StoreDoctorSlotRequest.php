<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDoctorSlotRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'slots' => ['present', 'array'],
            'slots.*.start_time' => ['required', 'date_format:H:i'],
            'slots.*.end_time' => ['required', 'date_format:H:i'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $slots = $this->input('slots', []);

            foreach ($slots as $index => $slot) {
                if (
                    isset($slot['start_time'], $slot['end_time']) &&
                    $slot['end_time'] <= $slot['start_time']
                ) {
                    $validator->errors()->add(
                        "slots.$index.end_time",
                        'End time must be greater than start time.'
                    );
                }
            }
        });
    }

    public function messages(): array
    {
        return [
            'start_date.required' => 'Start date is required.',
            'end_date.required' => 'End date is required.',
            'end_date.after_or_equal' => 'End date must be after or equal to start date.',
            'slots.present' => 'Slots field must be sent. Use [] to clear availability.',
            'slots.array' => 'Slots must be an array.',
            'slots.*.start_time.required' => 'Each slot must have a start time.',
            'slots.*.start_time.date_format' => 'Start time must be in 24-hour format like 09:00.',
            'slots.*.end_time.required' => 'Each slot must have an end time.',
            'slots.*.end_time.date_format' => 'End time must be in 24-hour format like 18:00.',
        ];
    }
}