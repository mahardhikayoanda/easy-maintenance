<?php

namespace Database\Seeders;

use App\Models\ManagerIsInChargeOfSite;
use Illuminate\Database\Seeder;

class SiteManagerSeeder extends Seeder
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
                // "Gangsar Priyadi",
                1,
                1
            ],
            [
                // "Gangsar Priyadi",
                1,
                2
            ],
            [
                // "Gangsar Priyadi",
                1,
                3
            ],
            [
                // "Gangsar Priyadi",
                1,
                4
            ],
            [
                // "Masyhudi",
                2,
                1
            ],
            [
                // "Masyhudi",
                2,
                2
            ],
            [
                // "Masyhudi",
                2,
                3
            ],
            [
                // "Masyhudi",
                2,
                4
            ],
            [
                // "Andi",
                3,
                1
            ],
            [
                // "Andi",
                3,
                2
            ],
            [
                // "Andi",
                3,
                3
            ],
            [
                // "Andi",
                3,
                4
            ],
            [
                // "Richard Tubagus",
                4,
                1
            ],
            [
                // "Richard Tubagus",
                4,
                2
            ],
            [
                // "Richard Tubagus",
                4,
                3
            ],
            [
                // "Richard Tubagus",
                4,
                4
            ],
            [
                // "Jim T",
                5,
                2
            ],
            [
                // "Jim T",
                5,
                3
            ],
            [
                // "Jim T",
                5,
                4
            ],
            [
                // "Tjandra ",
                6,
                2
            ],
            [
                // "Tjandra ",
                6,
                3
            ],
            [
                // "Tjandra ",
                6,
                4
            ],
            [
                // "Yanti",
                7,
                2
            ],
            [
                // "Yanti",
                7,
                3
            ],
            [
                // "Yanti",
                7,
                4
            ],
            [
                // "Agus Suhadarma",
                8,
                2
            ],
            [
                // "Agus Suhadarma",
                8,
                3
            ],
            [
                // "Agus Suhadarma",
                8,
                4
            ],
            [
                // "Budi Suwido",
                9,
                1
            ],
            [
                // "Edy Setiawan",
                10,
                1
            ],
            [
                // "Soleman",
                11,
                1
            ],
        ];
        foreach ($data as $index => $row) {

            ManagerIsInChargeOfSite::insert(
                [
                    'manager_id' => $row[0],
                    'site_id' => $row[1],
                    ]
                );
            }
        }
    }
