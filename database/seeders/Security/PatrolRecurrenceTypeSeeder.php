<?php

namespace Database\Seeders\Security;

use App\Helpers\Generate;
use App\Models\Security\Patrol\PatrolRecurrenceType;
use Illuminate\Database\Seeder;

class PatrolRecurrenceTypeSeeder extends Seeder
{
    /**
    * Run the database seeds.
    *
    * @return void
    */
    public function run()
    {
        PatrolRecurrenceType::insert([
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
