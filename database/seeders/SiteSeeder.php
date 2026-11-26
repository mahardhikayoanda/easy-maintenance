<?php

namespace Database\Seeders;

use App\Helpers\Generate;
use App\Models\Site;
use Illuminate\Database\Seeder;

class SiteSeeder extends Seeder
{
    /**
    * Run the database seeds.
    *
    * @return void
    */
    public function run()
    {

        $data = [
            [
                "Kempinski",
                "3",
                "Thamrin, Jl",
                "-",
                "Grand Indonesia"
            ],
            [
                "Upper Room",
                "10",
                "Thamrin, Jl",
                "-",
                "Tamam Wahana"
            ],
            [
                "Sutera Hall",
                "10",
                "Alam Sutera, Jl",
                "-",
                "Tamam Wahana"
            ],
            [
                "Kasablanka Hall",
                "10",
                "Kota Kasablanka",
                "-",
                "Tamam Wahana"
            ],
        ];


        foreach ($data as $index => $row) {
            Site::insert(
                [
                    'uuid' => Generate::uuid(),
                    'site_category_id' => $row[1],
                    'name' => $row[0],
                    'address' => $row[2],
                    'code' => '-',
                    'description' => $row[4],
                ],
            );
        }
    }
}
