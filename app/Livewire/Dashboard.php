<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;
use App\Models\FoodListing;
use App\Models\Reservation;
use App\Models\Vendor;
use App\Models\Pickup;

class Dashboard extends Component
{
    public function render()
    {
        $user = auth()->user();

        $stats = [];

        if ($user->isStudent()) {

            $stats['activeReservations'] = Reservation::where('user_id', $user->id)
                ->where('status', 'reserved')
                ->whereDoesntHave('pickup', function ($query) {
                    $query->whereNotNull('collected_at');
                })
                ->count();

            $stats['completedPickups'] = Pickup::whereHas('reservation', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
                ->whereNotNull('collected_at')
                ->count();

            $completedReservations = Reservation::with('foodListing')
                ->where('user_id', $user->id)
                ->whereHas('pickup', function ($query) {
                    $query->whereNotNull('collected_at');
                })
                ->get();

            $stats['totalSavings'] = $completedReservations->sum(function ($reservation) {
                $listing = $reservation->foodListing;

                if (! $listing) {
                    return 0;
                }

                return ($listing->original_price - $listing->discounted_price)
                    * $reservation->quantity;
            });
        }

        elseif ($user->isVendor()) {

            $vendor = Vendor::where('user_id', $user->id)->first();

            if ($vendor) {

                $stats['activeListings'] = FoodListing::where('vendor_id', $vendor->id)
                    ->available()
                    ->count();

                $stats['remainingStock'] = FoodListing::where('vendor_id', $vendor->id)
                    ->available()
                    ->sum('quantity');

                $stats['pendingPickups'] = Reservation::where('status', 'reserved')
                    ->whereHas('foodListing', function ($query) use ($vendor) {
                        $query->where('vendor_id', $vendor->id);
                    })
                    ->whereDoesntHave('pickup', function ($query) {
                        $query->whereNotNull('collected_at');
                    })
                    ->count();

                $stats['completedPickups'] = Pickup::whereHas('reservation.foodListing', function ($query) use ($vendor) {
                    $query->where('vendor_id', $vendor->id);
                })
                    ->whereNotNull('collected_at')
                    ->count();

            } else {
                $stats = [
                    'activeListings' => 0,
                    'remainingStock' => 0,
                    'pendingPickups' => 0,
                    'completedPickups' => 0,
                ];
            }
        }

        elseif ($user->isAdmin()) {

            $stats['totalUsers'] = User::count();
            $stats['totalVendors'] = Vendor::count();

            $stats['totalListings'] = FoodListing::count();
            $stats['totalReservations'] = Reservation::count();

            $stats['completedPickups'] = Pickup::whereNotNull('collected_at')->count();
        }

        $featuredListings = FoodListing::available()
            ->with(['vendor.user', 'foodCategory'])
            ->latest()
            ->take(4)
            ->get();

        return view('livewire.dashboard', [
            'user' => $user,
            'stats' => $stats,
            'availableListings' => FoodListing::available()->count(),
            'featuredListings' => $featuredListings,
        ]);
    }
}
