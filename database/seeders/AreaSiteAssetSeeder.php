<?php

namespace Database\Seeders;

use App\Helpers\Generate;
use App\Models\AreaSiteAsset as ModelsAreaSiteAsset;
use Illuminate\Database\Seeder;

class AreaSiteAssetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        ModelsAreaSiteAsset::insert([
            [
                "uuid" => "ae30049a-a079-11ee-99d9-16046ebb63e5",
                "area_id" => 1,
                "site_asset_id" => 291
            ],
            [
                "uuid" => "b10d3764-a079-11ee-b1a8-16046ebb63e5",
                "area_id" => 1,
                "site_asset_id" => 292
            ],
            [
                "uuid" => "58a377cf-07fe-4c53-8f60-b67d55b7de9b",
                "area_id" => 2,
                "site_asset_id" => 293
            ],
            [
                "uuid" => "8c0414ee-25d2-489a-bd86-be0ad1390e1f",
                "area_id" => 2,
                "site_asset_id" => 294
            ]
        ]);
    }
}
