<?php

namespace Database\Seeders;

use App\Models\Region;
use Illuminate\Database\Seeder;

class RegionSeeder extends Seeder
{
    /**
     * Add the first three regions. A region that is already there is left as it is.
     */
    public function run(): void
    {
        $regions = [
            ['name' => 'Annapurna', 'description' => 'Terraced villages, rhododendron forest and the walk to Annapurna Base Camp.', 'main_stop' => 'Base camp', 'altitude' => 4130, 'min_days' => 7, 'max_days' => 10],
            ['name' => 'Everest', 'description' => 'Sherpa villages, high monasteries and the trail to Everest Base Camp.', 'main_stop' => 'Base camp', 'altitude' => 5364, 'min_days' => 11, 'max_days' => 14],
            ['name' => 'Langtang', 'description' => 'A quiet valley of forest and yak pasture, north of Kathmandu.', 'main_stop' => 'Kyanjin Gompa', 'altitude' => 3870, 'min_days' => 7, 'max_days' => 8],
        ];

        foreach ($regions as $region) {
            Region::firstOrCreate(['name' => $region['name']], $region);
        }
    }
}
