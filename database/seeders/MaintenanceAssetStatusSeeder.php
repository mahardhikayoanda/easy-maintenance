<?php

namespace Database\Seeders;

use App\Helpers\Generate;
use App\Models\MaintenanceAssetStatus;
use Illuminate\Database\Seeder;

class MaintenanceAssetStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        MaintenanceAssetStatus::insert([
            [
                'uuid' => 'dab0afdd-6ff7-4a50-99ec-6783a5be959f',
                'name' => "Baru",
                'code' => "MAS-01",
                'description' => ""
            ],
            [
                'uuid' => '86881725-e834-4bc1-8da7-86b1aa4348e8',
                'name' => "Berjalan",
                'code' => "MAS-02",
                'description' => ""
            ],
            [
                'uuid' => '586bc126-1ba1-4d81-900d-ee1d4ef26008',
                'name' => "Approval",
                'code' => "MAS-03",
                'description' => ""
            ],
            [
                'uuid' => 'b1c012e9-968f-4a35-ad17-e54de7a3b76d',
                'name' => "Tunda",
                'code' => "MAS-04",
                'description' => ""
            ],
            [
                'uuid' => 'ee745ad2-5de7-4043-b293-e450164f4925',
                'name' => "Selesai",
                'code' => "MAS-05",
                'description' => ""
            ],
        ]);
    }
}
