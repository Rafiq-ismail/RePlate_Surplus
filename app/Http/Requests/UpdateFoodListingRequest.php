<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFoodListingRequest extends FormRequest
{
    public function authorize(): bool
    {
        $listing = $this->route('listing') ?? $this->route('food_listing');

        return $this->user() !== null && (
            $this->user()->isAdmin() ||
            ($this->user()->isVendor() && $listing && $this->user()->vendor?->id === $listing->vendor_id)
        );
    }

    public function rules(): array
    {
        return [
            'food_name' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'integer', 'exists:food_categories,id'],
            'description' => ['nullable', 'string', 'max:1000'],
            'original_price' => ['required', 'numeric', 'min:0.01', 'max:9999.99'],
            'discounted_price' => ['required', 'numeric', 'min:0.00', 'lte:original_price'],
            'quantity' => ['required', 'integer', 'min:0', 'max:10000'],
  
            'pickup_deadline' => [
                'required',
                'date',
                'after:' . now('Asia/Kuala_Lumpur')->format('Y-m-d H:i:s'),
            ],
            'status' => ['required', 'string', 'in:available,sold_out,expired'],
        ];
    }

    public function messages(): array
    {
        return [
            'food_name.required' => 'The food item name is required.',
            'category_id.required' => 'Please select a food category.',
            'discounted_price.lte' => 'The discounted price cannot be higher than the original price.',
            'quantity.min' => 'The quantity cannot be negative.',
            'status.in' => 'Status must be available, sold_out, or expired.',
            'pickup_deadline.after' => 'The pickup deadline must be in the future.',
        ];
    }
}
