<?php

namespace Database\Seeders\Security;

use App\Helpers\Generate;
use App\Models\Security\Patrol\PatrolType;
use Illuminate\Database\Seeder;

class PatrolTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        PatrolType::insert([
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
