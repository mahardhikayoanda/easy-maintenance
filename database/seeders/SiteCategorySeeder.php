<?php

namespace Database\Seeders;

use App\Helpers\Generate;
use App\Models\SiteCategory;
use Illuminate\Database\Seeder;

class SiteCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        $data = [
            ['name' => 'Salon / Klinik'],
            ['name' => 'Office Tower'],
            ['name' => 'Hotel'],
            ['name' => 'Rumah Sakit'],
            ['name' => 'Bengkel'],
            ['name' => 'Pool Kendaraan'],
            ['name' => 'Manufaktur'],
            ['name' => 'Perkebunan / Pertanian'],
            ['name' => 'Mining / Oil & Gas'],
            ['name' => 'MICE'],
        ];

        foreach ($data as $index => $row) {
            SiteCategory::insert(
                [
                    'uuid' => Generate::uuid(),
                    'name' => $row['name'],
                    'code' => 'SC-'.($index + 1),
                    'description' => '',
                ],
            );
        }
    }
}
