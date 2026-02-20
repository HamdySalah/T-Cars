<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCarRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Adjust auth logic as needed; assume authenticated users can create
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'brand' => ['required', 'string', 'max:100'],
            'model' => ['required', 'string', 'max:100'],
            'year' => ['required', 'integer', 'between:1900,' . now()->year],
            'price' => ['required', 'integer', 'min:0'],
            'status' => ['required', Rule::in(['new', 'used'])],
            'description' => ['nullable', 'string', 'max:5000'],
            'city_id' => ['required', 'exists:cities,id'],
            'images' => ['required', 'array', 'size:5'], // exactly 5 images
            'images.*' => ['file', 'mimes:jpg,jpeg,png,webp', 'max:5120'], // 5MB each
        ];
    }

    public function messages(): array
    {
        return [
            'images.size' => 'Exactly 5 images are required.',
        ];
    }
}