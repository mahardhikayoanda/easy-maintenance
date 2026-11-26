<?php

namespace Database\Seeders;

use App\Helpers\Generate;
use Illuminate\Database\Seeder;
use App\Models\ReminderType;

class ReminderTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        ReminderType::insert([
            [
                'uuid' => Generate::uuid(),
                'name' => "Bulanan",
                'code' => "RT-01",
                'description' => ""
            ],
            [
                'uuid' => Generate::uuid(),
                'name' => "Mingguan",
                'code' => "RT-02",
                'description' => ""
            ],
            [
                'uuid' => Generate::uuid(),
                'name' => "1 Kali",
                'code' => "RT-03",
                'description' => ""
            ],
            [
                'uuid' => Generate::uuid(),
                'name' => "3 Bulan",
                'code' => "RT-04",
                'description' => ""
            ],
            [
                'uuid' => Generate::uuid(),
                'name' => "4 Bulan",
                'code' => "RT-05",
                'description' => ""
            ],
            [
                'uuid' => Generate::uuid(),
                'name' => "6 Bulan",
                'code' => "RT-06",
                'description' => ""
            ],
            [
                'uuid' => Generate::uuid(),
                'name' => "1 Tahun",
                'code' => "RT-07",
                'description' => ""
            ],
            [
                'uuid' => Generate::uuid(),
                'name' => "Per 2 Minggu",
                'code' => "RT-08",
                'description' => ""
            ],
            [
                'uuid' => Generate::uuid(),
                'name' => "Per 2 bulan",
                'code' => "RT-09",
                'description' => ""
            ],
        ]);
    }
}
