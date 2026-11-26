<?php

namespace Database\Seeders;

use App\Helpers\Generate;
use App\Models\MaintenanceType;
use Illuminate\Database\Seeder;

class MaintenanceTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        MaintenanceType::insert([
            [
                'uuid' => Generate::uuid(),
                'name' => "Terjadwal",
                'code' => "MT-01",
                'description' => ""
            ],
            [
                'uuid' => Generate::uuid(),
                'name' => "Komplain",
                'code' => "MT-02",
                'description' => ""
            ],
        ]);
    }
}
