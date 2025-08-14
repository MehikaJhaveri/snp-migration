<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreIngredientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Authorize all users (adjust if needed)
    }

    public function rules(): array
    {
        return [
            'demand_id' => 'required|exists:demands,id',

            'ingredients' => 'required|array|min:1',
            'ingredients.*.name' => 'required|string|max:255',
            'ingredients.*.price' => 'required|numeric|min:0',
            'ingredients.*.quantity' => 'required|numeric|min:0',
            'ingredients.*.unit_id' => 'required|exists:units,id',
            'ingredients.*.type' => 'required|string|max:100',
            'ingredients.*.seller_name' => 'required|string|max:255',
            'ingredients.*.bill' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'demand_id.required' => 'Demand ID is required.',
            'ingredients.required' => 'At least one ingredient is required.',
            'ingredients.*.name.required' => 'Ingredient name is required.',
            'ingredients.*.price.required' => 'Price is required.',
            'ingredients.*.unit_id.exists' => 'Unit ID is invalid.',
            'ingredients.*.bill.mimes' => 'Only JPG, PNG, or PDF files are allowed for bills.',
        ];
    }
}
