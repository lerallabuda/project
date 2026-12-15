<?php

namespace App\Http\Requests;

use App\Models\YogaClass;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class YogaClassRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'instructor_id' => [
                'required',
                'exists:instructors,id',
            ],
            'title' => [
                'required',
                'string',
                'max:120',
            ],
            'description' => [
                'required',
                'string',
                'max:5000',
            ],
            'level' => [
                'required',
                Rule::in(YogaClass::LEVELS),
            ],
            'duration' => [
                'required',
                'integer',
                'min:15',
                'max:240',
            ],
            'price' => [
                'required',
                'numeric',
                'min:0',
                'max:9999.99',
            ],
            'image' => [
                'nullable',
                'string',
                Rule::in(config('yoga_class_images', [])),
            ],
        ];
    }
}
