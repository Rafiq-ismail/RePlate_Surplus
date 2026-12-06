<?php

namespace App\Http\Requests;

use App\Models\FoodListing;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isStudent() ?? false;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public static function reservationRules(): array
    {
        return [
            'food_listing_id' => ['required', 'integer', 'exists:food_listings,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ];
    }

    public function rules(): array
    {
        return self::reservationRules();
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $listing = FoodListing::query()->find($this->input('food_listing_id'));

            if (! $listing) {
                return;
            }

            foreach (self::listingErrors($listing, (int) $this->input('quantity')) as $field => $message) {
                $validator->errors()->add($field, $message);
            }
        });
    }

    /**
     * @return array<string, string>
     */
    public static function listingErrors(FoodListing $listing, int $quantity): array
    {
        $errors = [];

        if ($quantity > $listing->quantity_available) {
            $errors['quantity'] = 'The requested quantity is no longer available.';
        }

        if (! $listing->pickup_deadline || $listing->pickup_deadline->isPast()) {
            $errors['food_listing_id'] = 'This food listing has passed its pickup deadline.';
        }

        return $errors;
    }
}
