<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\Vendor;
use App\Models\FoodListing;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ResetDemoData extends Command
{
    protected $signature = 'demo:reset';

    protected $description = 'Reset RePlate demo listings, reservations, and pickups';

    public function handle(): int
    {
        DB::transaction(function () {
            $vendorUsers = User::whereIn('email', [
                'vendor@example.com',
                'bakehouse@example.com',
            ])->pluck('id');

            $vendorIds = Vendor::whereIn('user_id', $vendorUsers)
                ->pluck('id');

            $listingIds = FoodListing::whereIn('vendor_id', $vendorIds)
                ->pluck('id');

            $reservationIds = DB::table('reservations')
                ->whereIn('food_listing_id', $listingIds)
                ->pluck('id');

            DB::table('pickups')
                ->whereIn('reservation_id', $reservationIds)
                ->delete();

            DB::table('reservations')
                ->whereIn('food_listing_id', $listingIds)
                ->delete();

            FoodListing::whereIn('id', $listingIds)->delete();
        });

        $this->call('db:seed', [
            '--class' => 'Database\\Seeders\\DatabaseSeeder',
        ]);

        $this->info('RePlate demo data has been reset successfully.');

        return self::SUCCESS;
    }
}
