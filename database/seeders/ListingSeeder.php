<?php

namespace Database\Seeders;

use App\Enums\ListingStatus;
use App\Enums\UserRole;
use App\Models\EnergyListing;
use App\Models\User;
use Illuminate\Database\Seeder;

class ListingSeeder extends Seeder
{
    public function run(): void
    {
        $prosumers = User::where('role', UserRole::Prosumer)->get();

        $samples = [
            ['kwh' => 32.5, 'remaining' => 32.5, 'price' => 1050],
            ['kwh' => 18.0, 'remaining' => 14.0, 'price' => 1100],
            ['kwh' => 64.0, 'remaining' => 42.0, 'price' => 950],
        ];

        foreach ($prosumers as $i => $prosumer) {
            $sample = $samples[$i % count($samples)];
            $status = $sample['remaining'] < $sample['kwh']
                ? ListingStatus::PartiallyFilled
                : ListingStatus::Active;

            EnergyListing::create([
                'prosumer_id' => $prosumer->id,
                'total_kwh' => $sample['kwh'],
                'remaining_kwh' => $sample['remaining'],
                'price_per_kwh' => $sample['price'],
                'status' => $status,
            ]);
        }
    }
}
