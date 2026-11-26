<?php

namespace Database\Seeders;

use App\Helpers\Generate;
use App\Models\MaintenanceRecurrenceType;
use Illuminate\Database\Seeder;
use App\Models\UserRole;

class MaintenanceRecurrenceTypeSeeder extends Seeder
{
    /**
    * Run the database seeds.
    *
    * @return void
    */
    public function run()
    {
        MaintenanceRecurrenceType::insert([
            [
                'uuid' => Generate::uuid(),
                'name' => "Daily",
                'code' => "harian",
                'description' => null
            ],
            [
                'uuid' => Generate::uuid(),
                'name' => "Weekly",
                'code' => "mingguan",
                'description' => null
            ],
            [
                'uuid' => Generate::uuid(),
                'name' => "Monthly",
                'code' => "bulanan",
                'description' => null
            ],
            [
                'uuid' => Generate::uuid(),
                'name' => "Yearly",
                'code' => "tahunan",
                'description' => null
            ],
        ]);
    }
}
