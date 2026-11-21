<?php

namespace Database\Seeders;

use App\Models\OriginArea;
use Illuminate\Database\Seeder;

class OriginAreaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $areas = [
            ['name' => 'Cinere', 'slug' => 'cinere', 'distance_km' => 3.50],
            ['name' => 'Fatmawati', 'slug' => 'fatmawati', 'distance_km' => 4.20],
            ['name' => 'Cilandak', 'slug' => 'cilandak', 'distance_km' => 4.80],
            ['name' => 'Lebak Bulus', 'slug' => 'lebak-bulus', 'distance_km' => 5.50],
            ['name' => 'Ragunan', 'slug' => 'ragunan', 'distance_km' => 6.40],
            ['name' => 'Ciputat', 'slug' => 'ciputat', 'distance_km' => 7.80],
            ['name' => 'Depok (Margonda)', 'slug' => 'depok-margonda', 'distance_km' => 11.20],
            ['name' => 'Pamulang', 'slug' => 'pamulang', 'distance_km' => 12.50],
        ];

        foreach ($areas as $area) {
            OriginArea::query()->updateOrCreate(
                ['slug' => $area['slug']],
                $area
            );
        }
    }
}
