<?php

namespace Database\Seeders\Housekeeping;

use App\Helpers\Generate;
use App\Models\Housekeeping\Upkeep\UpkeepRecurrenceType;
use Illuminate\Database\Seeder;

class UpkeepRecurrenceTypeSeeder extends Seeder
{
    /**
    * Run the database seeds.
    *
    * @return void
    */
    public function run()
    {
        UpkeepRecurrenceType::insert([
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
