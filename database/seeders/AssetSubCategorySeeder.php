<?php

namespace Database\Seeders;

use App\Helpers\Generate;
use App\Models\AssetSubCategory;
use Illuminate\Database\Seeder;

class AssetSubCategorySeeder extends Seeder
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
                "1",
                "CASSETTE"
            ],
            [
                "1",
                "2",
                "MINI SPLIT"
            ],
            [
                "1",
                "3",
                "SPLIT DUCT"
            ],
            [
                "1",
                "4",
                "WALL MOUNTED"
            ],
            [
                "2",
                "5",
                "GENERATOR SET"
            ],
            [
                "2",
                "6",
                "PANEL LISTRIK"
            ],
            [
                "3",
                "7",
                "MEDIUM TEMP"
            ],
            [
                "3",
                "8",
                "LOW TEMP"
            ],
        ];

        foreach ($data as $index => $row) {
            AssetSubCategory::insert(
                [
                    'uuid' => Generate::uuid(),
                    'asset_category_id' => $row[0],
                    'name' => $row[2],
                    'code' => '-',
                    'description' => '',
                ],
            );
        }
    }
}


// $data = [
    //     ['asset_category_id' => '1','name' => 'Atap'],
    //     ['asset_category_id' => '1','name' => 'Pintu'],
    //     ['asset_category_id' => '1','name' => 'Dinding'],
    //     ['asset_category_id' => '1','name' => 'Lantai'],
    //     ['asset_category_id' => '1','name' => 'Taman'],

    //     ['asset_category_id' => '2','name' => 'Panenl MVMDP'],
    //     ['asset_category_id' => '2','name' => 'Transformator'],
    //     ['asset_category_id' => '2','name' => 'Panel LVMDP'],
    //     ['asset_category_id' => '2','name' => 'Kapasitor Bank'],
    //     ['asset_category_id' => '2','name' => 'Kabel Feeder'],
    //     ['asset_category_id' => '2','name' => 'Meter PLN'],

    //     ['asset_category_id' => '3','name' => 'Generator Set'],
    //     ['asset_category_id' => '3','name' => 'Panel Generator'],
    //     ['asset_category_id' => '3','name' => 'Tangki Solar'],

    //     ['asset_category_id' => '4','name' => 'Panel Penerangan'],
    //     ['asset_category_id' => '4','name' => 'Penerangan Dalam'],
    //     ['asset_category_id' => '4','name' => 'Penerangan Luar'],

    //     ['asset_category_id' => '5','name' => 'Panel Pemadam'],
    //     ['asset_category_id' => '5','name' => 'Pompa Jockey'],
    //     ['asset_category_id' => '5','name' => 'Pompa Elektrik'],
    //     ['asset_category_id' => '5','name' => 'Pompa Diesel'],
    //     ['asset_category_id' => '5','name' => 'GWT'],
    //     ['asset_category_id' => '5','name' => 'Sprinkler'],
    //     ['asset_category_id' => '5','name' => 'Transformator'],
    //     ['asset_category_id' => '5','name' => 'Hydrant Box'],
    //     ['asset_category_id' => '5','name' => 'Siamese'],
    //     ['asset_category_id' => '5','name' => 'Instalasi Pemipaan'],
    //     ['asset_category_id' => '5','name' => 'Extuingusher'],
    //     ['asset_category_id' => '5','name' => 'Truk Pemadam'],

    //     ['asset_category_id' => '6','name' => 'GWT (Tangki Air)'],
    //     ['asset_category_id' => '6','name' => 'Meteran PDAM'],
    //     ['asset_category_id' => '6','name' => 'Foot Valve'],
    //     ['asset_category_id' => '6','name' => 'Jockey Pump'],
    //     ['asset_category_id' => '6','name' => 'Torn Air'],
    //     ['asset_category_id' => '6','name' => 'Booster Pump'],

    //     ['asset_category_id' => '7','name' => 'System Chiller - Panel AC'],
    //     ['asset_category_id' => '7','name' => 'System Chiller - Unit Chiller'],
    //     ['asset_category_id' => '7','name' => 'System Chiller - Pompa Chiller'],
    //     ['asset_category_id' => '7','name' => 'System Chiller - Pemipaan Chiller'],
    //     ['asset_category_id' => '7','name' => 'System Chiller - Unit Cooling Tower'],
    //     ['asset_category_id' => '7','name' => 'System Chiller - Pompa Cooling Tower'],
    //     ['asset_category_id' => '7','name' => 'System Chiller - Pemipaan Cooling Tower'],
    //     ['asset_category_id' => '7','name' => 'System Chiller - AHU'],
    //     ['asset_category_id' => '7','name' => 'System Chiller - FCU'],
    //     ['asset_category_id' => '7','name' => 'System AC Split Dutc - Unit Outdoor'],
    //     ['asset_category_id' => '7','name' => 'System AC Split Dutc - Unit Indoor'],
    //     ['asset_category_id' => '7','name' => 'System AC Split Dutc - Pemipaan'],
    //     ['asset_category_id' => '7','name' => 'System AC Lainnya - Mini Split'],
    //     ['asset_category_id' => '7','name' => 'System AC Lainnya - AC Cassette'],

    //     ['asset_category_id' => '8','name' => 'Freezer / Cold Room - System Indoor'],
    //     ['asset_category_id' => '8','name' => 'Freezer / Cold Room - System Outdoor'],
    //     ['asset_category_id' => '8','name' => 'Freezer / Cold Room - Pemipaan'],
    //     ['asset_category_id' => '8','name' => 'Model Independen - Under Counter'],
    //     ['asset_category_id' => '8','name' => 'Model Independen - Chest Freezer'],
    //     ['asset_category_id' => '8','name' => 'Model Independen - Kulkas'],

    //     ['asset_category_id' => '9','name' => 'Elevator / Lift - Sangkar Lift'],
    //     ['asset_category_id' => '9','name' => 'Elevator / Lift - Mesin Lift'],
    //     ['asset_category_id' => '9','name' => 'Escalator - Unit'],
    //     ['asset_category_id' => '9','name' => 'Escalator - Motor Elektrik'],

    //     ['asset_category_id' => '10','name' => 'System CCTV - DVR'],
    //     ['asset_category_id' => '10','name' => 'System CCTV - Kamera CCTV'],
    //     ['asset_category_id' => '10','name' => 'System PA - Panel Utama'],
    //     ['asset_category_id' => '10','name' => 'System PA - Speaker'],
    //     ['asset_category_id' => '10','name' => 'Deteksi Kebakaran - Detektor Asap'],
    //     ['asset_category_id' => '10','name' => 'Deteksi Kebakaran - Detektor Api'],
    //     ['asset_category_id' => '10','name' => 'UPS back up'],
    //     ['asset_category_id' => '10','name' => 'Komputer - Laptop'],
    //     ['asset_category_id' => '10','name' => 'Komputer - PC'],
    //     ['asset_category_id' => '10','name' => 'Komputer - Server'],

    //     ['asset_category_id' => '11','name' => 'Ruangan'],
    //     ['asset_category_id' => '11','name' => 'Panel STP'],
    //     ['asset_category_id' => '11','name' => 'Tangki Influent'],
    //     ['asset_category_id' => '11','name' => 'Tangki Aerasi'],
    //     ['asset_category_id' => '11','name' => 'Tangki Sedimen'],
    //     ['asset_category_id' => '11','name' => 'Tangki Effuent'],
    //     ['asset_category_id' => '11','name' => 'Pompa Klorin'],
    //     ['asset_category_id' => '11','name' => 'Septic Tank'],
    //     ['asset_category_id' => '11','name' => 'Grease Trap'],

    //     ['asset_category_id' => '12','name' => 'Mesin Makanan'],
    //     ['asset_category_id' => '12','name' => 'Mesin Pengering Rambut'],
    //     ['asset_category_id' => '12','name' => 'Mesin Laundry'],
    //     ['asset_category_id' => '12','name' => 'Peralatan RS - Mesin X-Ray'],
    //     ['asset_category_id' => '12','name' => 'Peralatan RS - Mesin USG'],
    //     ['asset_category_id' => '12','name' => 'Mesin Otomotif - Dongkrak'],
    //     ['asset_category_id' => '12','name' => 'Mesin Otomotif - Mesin Spooring Balancing'],
    //     ['asset_category_id' => '12','name' => 'Mesin Otomotif - Mesin Steam'],
    //     ['asset_category_id' => '12','name' => 'Mesin Produksi'],
    //     ['asset_category_id' => '12','name' => 'Mesin Pertanian - Traktor'],
    //     ['asset_category_id' => '12','name' => 'Mesin Pertanian - Mesin Giling Padi'],
    //     ['asset_category_id' => '12','name' => 'Mesin - Mesin Lainnya'],



    // ];
