<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTreatmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $treatmentId = $this->route('treatment')->id;

        return [
            'title' => [
                'required',
                'string',
                'max:255',
                Rule::unique('treatments', 'title')->ignore($treatmentId),
            ],
            'duration' => ['required', 'integer', 'min:1'],
            'price' => ['required', 'numeric', 'min:0'],
            'user_ids' => ['required', 'array', 'min:1'],
            'user_ids.*' => [
                'integer',
                Rule::exists('users', 'id')->where(fn ($query) => $query->where('role', 'doctor')),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'title.unique' => 'This treatment title already exists.',
        ];
    }
}