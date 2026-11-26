<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Helpers\Generate;
use App\Models\AssetCategory;
use App\Models\AssetSubCategory;
use App\Models\MaintenanceAssetHandlingType;
class MaintenanceAssetHandlingTypeSeeder extends Seeder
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
                "3",
                "Tekanan Kompresor",
                "PSI",
                "-",
                "-"
            ],
            [
                "1",
                "3",
                "Besaran Ampere",
                "Ampere",
                "-",
                "-"
            ],
            [
                "1",
                "3",
                "Kondisi Filter Drier",
                "Visual ( OK / NOK )",
                "-",
                "-"
            ],
            [
                "1",
                "3",
                "Kondisi Filter Evap",
                "Visual ( OK / NOK )",
                "-",
                "-"
            ],
            [
                "1",
                "4",
                "Tekanan Kompresor",
                "PSI",
                "-",
                "-"
            ],
            [
                "1",
                "4",
                "Besaran Ampere",
                "Ampere",
                "-",
                "-"
            ],
            [
                "1",
                "4",
                "Kondisi Filter Drier",
                "Visual ( OK / NOK )",
                "-",
                "-"
            ],
            [
                "1",
                "4",
                "Kondisi Filter Evap",
                "Visual ( OK / NOK )",
                "-",
                "-"
            ],
            [
                "1",
                "1",
                "Tekanan Kompresor",
                "PSI",
                "-",
                "-"
            ],
            [
                "1",
                "1",
                "Besaran Ampere",
                "Ampere",
                "-",
                "-"
            ],
            [
                "1",
                "1",
                "Kondisi Filter Drier",
                "Visual ( OK / NOK )",
                "-",
                "-"
            ],
            [
                "1",
                "1",
                "Kondisi Filter Evap",
                "Visual ( OK / NOK )",
                "-",
                "-"
            ],
            [
                "1",
                "2",
                "Tekanan Kompresor",
                "PSI",
                "-",
                "-"
            ],
            [
                "1",
                "2",
                "Besaran Ampere",
                "Ampere",
                "-",
                "-"
            ],
            [
                "1",
                "2",
                "Kondisi Filter Drier",
                "Visual ( OK / NOK )",
                "-",
                "-"
            ],
            [
                "1",
                "2",
                "Kondisi Filter Evap",
                "Visual ( OK / NOK )",
                "-",
                "-"
            ],
            [
                "3",
                "7",
                "Tekanan Kompresor ",
                "PSI",
                "-",
                "-"
            ],
            [
                "3",
                "7",
                "Besaran Ampere",
                "Ampere",
                "-",
                "-"
            ],
            [
                "3",
                "7",
                "Kondisi Filter Drier",
                "Visual ( OK / NOK )",
                "-",
                "-"
            ],
            [
                "3",
                "8",
                "Tekanan Kompresor ",
                "PSI",
                "-",
                "-"
            ],
            [
                "3",
                "8",
                "Besaran Ampere",
                "Ampere",
                "-",
                "-"
            ],
            [
                "3",
                "8",
                "Kondisi Filter Drier",
                "Visual ( OK / NOK )",
                "-",
                "-"
            ],
            [
                "2",
                "6",
                "Besaran Voltage",
                "Volt",
                "-",
                "-"
            ],
            [
                "2",
                "6",
                "Besaran Ampere RST",
                "Ampere",
                "-",
                "-"
            ],
            [
                "2",
                "6",
                "Kondisi Panel",
                "Visual ( OK / NOK )",
                "-",
                "-"
            ],
        ];
        foreach ($data as $row) {
            MaintenanceAssetHandlingType::insert(
                [
                    'uuid' => Generate::uuid(),
                    'asset_category_id' => $row[0] ,
                    'asset_sub_category_id' => $row[1],
                    'name' =>  $row[2],
                    'code' => '-',
                    'unit_of_measure' => $row[3],
                    'description' => '',
                ],
            );
        }

    }
}
