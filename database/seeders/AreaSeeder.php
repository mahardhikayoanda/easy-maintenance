<?php

namespace Database\Seeders;

use App\Models\Area;
use Illuminate\Database\Seeder;

class AreaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Area::insert([
            "uuid" => 'a1cf67a4-a079-11ee-85c1-16046ebb63e5',
            "site_id" => 5,
            "name" => "Ruang A01",
            "code" => "A01",
            "detail_location" => "Sebelah tangga lantai 2"
        ]);

        Area::insert([
            "uuid" => '7f122d5b-4408-4dd9-aee8-f09f55413e58',
            "site_id" => 6,
            "name" => "Ruang B01",
            "code" => "B01",
            "detail_location" => "Sebelah tangga lantai 3 dibawah lantai 4"
        ]);
    }
}
