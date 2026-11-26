<?php

namespace Database\Seeders;

use App\Helpers\Generate;
use App\Models\AssetBrand;
use Illuminate\Database\Seeder;

class AssetBrandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        AssetBrand::insert([
            [
                'uuid' => Generate::uuid(),
                'name' => "YORK",
                'code' => "-",
                'description' => "",
            ],
            [
                'uuid' => Generate::uuid(),
                'name' => "YORK BOC55-53606",
                'code' => "-",
                'description' => "",
            ],
            [
                'uuid' => Generate::uuid(),
                'name' => "PANASONIC",
                'code' => "-",
                'description' => "",
            ],
            [
                'uuid' => Generate::uuid(),
                'name' => "PANASONIC CU-C18 DKH",
                'code' => "-",
                'description' => "",
            ],
            [
                'uuid' => Generate::uuid(),
                'name' => "MITSUBISHI ELEKTRIK",
                'code' => "-",
                'description' => "",
            ],
            [
                'uuid' => Generate::uuid(),
                'name' => "CHANGHONG CSC-18YZ",
                'code' => "-",
                'description' => "",
            ],
            [
                'uuid' => Generate::uuid(),
                'name' => "MAN",
                'code' => "-",
                'description' => "",
            ],
        ]);
    }
}
