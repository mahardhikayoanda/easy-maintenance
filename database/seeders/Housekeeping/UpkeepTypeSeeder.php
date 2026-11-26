<?php

namespace Database\Seeders\Housekeeping;

use App\Helpers\Generate;
use App\Models\Housekeeping\Upkeep\UpkeepType;
use Illuminate\Database\Seeder;

class UpkeepTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        UpkeepType::insert([
            [
                'uuid' => Generate::uuid(),
                'name' => "Terjadwal",
                'code' => "PT-01",
                'description' => ""
            ],
            [
                'uuid' => Generate::uuid(),
                'name' => "Komplain",
                'code' => "PT-02",
                'description' => ""
            ],
        ]);
    }
}
