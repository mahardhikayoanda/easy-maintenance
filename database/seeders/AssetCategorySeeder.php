<?php

namespace Database\Seeders;

use App\Helpers\Generate;
use App\Models\AssetCategory;
use Illuminate\Database\Seeder;

class AssetCategorySeeder extends Seeder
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
                "1",
                "AIR CONDITIONING"
            ],
            [
                "2",
                "ELEKTRIKAL"
            ],
            [
                "3",
                "REFRIGERATION"
            ],
        ];

        foreach ($data as $index => $row) {
            AssetCategory::insert(
                [
                    'uuid' => Generate::uuid(),
                    'name' => $row[1],
                    'code' => '-',
                    'description' => '',
                ],
            );
        }
    }
}

// $data = [
    //     ['name' => 'Struktur & Lansekap'],
    //     ['name' => 'System Kelistrikan'],
    //     ['name' => 'Pembangkit Listrik'],
    //     ['name' => 'Penerangan'],
    //     ['name' => 'Pemadam Kebakaran'],
    //     ['name' => 'System Plumbing'],
    //     ['name' => 'Pendingin Ruangan'],
    //     ['name' => 'Pendingin Makanan'],
    //     ['name' => 'Transportasi Gedung'],
    //     ['name' => 'System Elektronik '],
    //     ['name' => 'Pengolohan Limbah'],
    //     ['name' => 'Mesin-Mesin'],
    // ];

    // foreach ($data as $index => $row) {
        //     AssetCategory::insert(
            //         [
                //             'uuid' => Generate::uuid(),
                //             'name' => $row['name'],
                //             'code' => 'AC-'. ($index + 1),
                //             'description' => '',
                //         ],
                //     );
                // }
