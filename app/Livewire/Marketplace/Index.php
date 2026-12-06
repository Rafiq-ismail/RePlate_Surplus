<?php

namespace App\Livewire\Marketplace;

use App\Models\FoodCategory;
use App\Models\FoodListing;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Index extends Component
{
    public string $search = '';
    public string $categoryId = '';
    public string $sortBy = 'recommended';

    public function render(): View
    {
        $query = FoodListing::query()
            ->available()
            ->with(['vendor', 'foodCategory']);

        if ($this->search !== '') {
            $query->where(function ($q) {
                $q->where('food_name', 'like', '%' . $this->search . '%')
                    ->orWhereHas('vendor', function ($vq) {
                        $vq->where('business_name', 'like', '%' . $this->search . '%');
                    });
            });
        }

        if ($this->categoryId !== '') {
            $query->where('category_id', $this->categoryId);
        }

        if ($this->sortBy === 'price_asc') {
            $query->orderBy('discounted_price', 'asc');
        } elseif ($this->sortBy === 'price_desc') {
            $query->orderBy('discounted_price', 'desc');
        } else {
            $query->orderBy('pickup_deadline', 'asc');
        }

        return view('livewire.marketplace.index', [
            'listings' => $query->get(),
            'categories' => FoodCategory::query()->orderBy('name')->get(),
            'totalAvailable' => FoodListing::query()->available()->count(),
        ]);
    }
}
