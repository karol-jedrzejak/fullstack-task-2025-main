<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Ads;
use App\Models\AdsEvents;

class AdsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Ads::factory()
            ->count(6)
            ->has(
                AdsEvents::factory()
                    ->count(6)
            )
            ->create();
    }
}
