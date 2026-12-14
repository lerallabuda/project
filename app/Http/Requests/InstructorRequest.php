<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InstructorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // доступ уже ограничен middleware 'admin'
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'specialization' => ['required', 'string', 'max:60'],
            'bio' => ['required', 'string', 'max:3000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
