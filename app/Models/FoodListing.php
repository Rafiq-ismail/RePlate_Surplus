<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FoodListing extends Model
{
    use HasFactory;

    protected $fillable = [
        'vendor_id',
        'category_id',
        'food_name',
        'description',
        'image_path',
        'original_price',
        'discounted_price',
        'quantity',
        'pickup_deadline',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'original_price' => 'decimal:2',
            'discounted_price' => 'decimal:2',
            'quantity' => 'integer',
            'pickup_deadline' => 'datetime',
        ];
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function foodCategory(): BelongsTo
    {
        return $this->belongsTo(FoodCategory::class, 'category_id');
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    public function scopeAvailable(Builder $query): void
    {
        $query->where('status', 'available')
            ->where(function ($q) {
                $q->whereNull('pickup_deadline')
                    ->orWhere('pickup_deadline', '>', now());
            })
            ->where('quantity', '>', 0);
    }

    public function scopeForVendor(Builder $query, int $vendorId): void
    {
        $query->where('vendor_id', $vendorId);
    }

    public function getNameAttribute(): ?string
    {
        return $this->attributes['food_name'] ?? null;
    }

    public function getPriceAttribute(): ?string
    {
        return $this->attributes['original_price'] ?? null;
    }

    public function getQuantityAvailableAttribute(): int
    {
        return (int) ($this->attributes['quantity'] ?? 0);
    }

    public function getDiscountPercentageAttribute(): float
    {
        $original = (float) ($this->attributes['original_price'] ?? 0);
        $discounted = (float) ($this->attributes['discounted_price'] ?? 0);

        if ($original > 0 && $discounted >= 0 && $discounted <= $original) {
            return round((($original - $discounted) / $original) * 100, 2);
        }

        return 0.0;
    }

    public function getSavingsAmountAttribute(): float
    {
        $original = (float) ($this->attributes['original_price'] ?? 0);
        $discounted = (float) ($this->attributes['discounted_price'] ?? 0);

        return max(0, round($original - $discounted, 2));
    }

    public function isExpired(): bool
    {
        return $this->pickup_deadline !== null && $this->pickup_deadline->isPast();
    }
}
