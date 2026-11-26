<?php

namespace Database\Seeders\Backup;

use App\Models\SiteAssetFile;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SiteAssetFileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $datas = json_decode('[
            {
              "id": 1,
              "uuid": "95eaaa6c-9165-11ed-b5ac-821bb9f964bf",
              "site_asset_id": 243,
              "file_id": 16448,
              "name": "ex-3.1.jpeg",
              "code": null,
              "address": null,
              "is_active": 0,
              "version": 0,
              "created_by": 11,
              "updated_by": 11,
              "deleted_by": 1,
              "created_at": "2023-1-11 11:08:21",
              "updated_at": "2023-1-11 15:10:08",
              "deleted_at": "2023-01-11 15:10:08"
            },
            {
              "id": 2,
              "uuid": "53b02fca-ba62-11ed-9ccc-821bb9f964bf",
              "site_asset_id": 790,
              "file_id": 23211,
              "name": "700 FCU-2.jpg",
              "code": null,
              "address": null,
              "is_active": 1,
              "version": 0,
              "created_by": 1,
              "updated_by": 1,
              "deleted_by": null,
              "created_at": "2023-3-4 14:58:19",
              "updated_at": "2023-3-4 14:58:19",
              "deleted_at": null
            }
          ]',true);
          foreach ($datas as $data) {
            $data['created_at'] = ($data['created_at']!=null) ? Carbon::parse($data['created_at'])->subHours(7)->timestamp : null;
            $data['updated_at'] = ($data['updated_at']!=null) ? Carbon::parse($data['updated_at'])->subHours(7)->timestamp : null;
            $data['deleted_at'] = ($data['deleted_at']!=null) ? Carbon::parse($data['deleted_at'])->subHours(7)->timestamp : null;
            SiteAssetFile::create($data);
          }
          DB::select("SELECT setval('site_asset_files_id_seq', 2, true)");
    }
}
