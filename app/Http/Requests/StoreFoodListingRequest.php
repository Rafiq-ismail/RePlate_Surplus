<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreFoodListingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null
            && ($this->user()->isVendor() || $this->user()->isAdmin());
    }

    public function rules(): array
    {
        return [
            'food_name' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'integer', 'exists:food_categories,id'],
            'description' => ['nullable', 'string', 'max:1000'],

            'food_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'original_price' => ['required', 'numeric', 'min:0.01', 'max:9999.99'],
            'discounted_price' => ['required', 'numeric', 'min:0.00', 'lte:original_price'],
            'quantity' => ['required', 'integer', 'min:1', 'max:10000'],

            'pickup_deadline' => [
                'required',
                'date',
                'after:' . now('Asia/Kuala_Lumpur')->format('Y-m-d H:i:s'),
            ],

            'status' => ['nullable', 'string', 'in:available,sold_out,expired'],
        ];
    }

    public function messages(): array
    {
        return [
            'food_name.required' => 'The food item name is required.',
            'category_id.required' => 'Please select a food category.',
            'category_id.exists' => 'The selected food category does not exist.',

            'food_image.image' => 'Please upload a valid food image.',
            'food_image.mimes' => 'Only JPG, JPEG, PNG and WEBP images are allowed.',
            'food_image.max' => 'The food image must not exceed 5MB.',

            'original_price.required' => 'The original price is required.',
            'discounted_price.required' => 'The discounted surplus price is required.',
            'discounted_price.lte' => 'The discounted price cannot be higher than the original price.',
            'quantity.required' => 'Please enter the available quantity.',
            'quantity.min' => 'The available quantity must be at least 1 unit.',
            'pickup_deadline.required' => 'The pickup deadline is required.',
            'pickup_deadline.after' => 'The pickup deadline must be in the future.',
        ];
    }
}
