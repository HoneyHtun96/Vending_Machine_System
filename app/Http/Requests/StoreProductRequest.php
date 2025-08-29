<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // Ensure all fields are required
            'name' => 'required|string|max:255',
            // Price must be positive
            'price' => 'required|numeric|gt:0',
            // Available quantity must be non-negative
            'quantity_available' => 'required|integer|min:0',
        ];
    }
}
