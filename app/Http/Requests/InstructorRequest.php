<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class InstructorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'specialization' => ['required', 'string', 'max:60'],
            'bio' => ['required', 'string', 'max:3000'],

            'photo' => [
                'required',
                'string',
                Rule::in(config('instructor_photos', [])),
            ],
        ];
    }
}
