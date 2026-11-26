<?php

namespace Database\Seeders\Backup;

use App\Models\AssetCategory;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AssetCategoriesSeeder extends Seeder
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
              "id": 2,
              "uuid": "f7947512-21ea-11ed-ade9-8afe827cb025",
              "name": "ELEKTRIKAL",
              "code": "-",
              "description": "",
              "is_active": 1,
              "version": 0,
              "created_by": null,
              "updated_by": null,
              "deleted_by": null,
              "created_at": null,
              "updated_at": null,
              "deleted_at": null
            },
            {
              "id": 3,
              "uuid": "f794a2a8-21ea-11ed-9cd0-8afe827cb025",
              "name": "REFRIGERATION",
              "code": "-",
              "description": "",
              "is_active": 1,
              "version": 0,
              "created_by": null,
              "updated_by": null,
              "deleted_by": null,
              "created_at": null,
              "updated_at": null,
              "deleted_at": null
            },
            {
              "id": 4,
              "uuid": "2b98a21c-3d60-11ed-87d2-8afe827cb025",
              "name": "devCategory",
              "code": "dev",
              "description": null,
              "is_active": 0,
              "version": 0,
              "created_by": 33,
              "updated_by": 33,
              "deleted_by": 1,
              "created_at": "2022-9-26 12:57:57",
              "updated_at": "2022-11-2 13:01:34",
              "deleted_at": "2022-11-02 13:01:34"
            },
            {
              "id": 1,
              "uuid": "f79422b0-21ea-11ed-8aa7-8afe827cb025",
              "name": "HVAC",
              "code": "-",
              "description": "",
              "is_active": 1,
              "version": 1,
              "created_by": null,
              "updated_by": 1,
              "deleted_by": null,
              "created_at": null,
              "updated_at": "2022-11-10 13:09:33",
              "deleted_at": null
            },
            {
              "id": 6,
              "uuid": "f68d2bf8-c6c9-11ed-b429-821bb9f964bf",
              "name": "HOUSE KEEPING",
              "code": "HK01",
              "description": "-",
              "is_active": 1,
              "version": 0,
              "created_by": 1,
              "updated_by": 1,
              "deleted_by": null,
              "created_at": "2023-3-20 09:50:24",
              "updated_at": "2023-3-20 09:50:24",
              "deleted_at": null
            },
            {
              "id": 5,
              "uuid": "d6412764-c6c9-11ed-97ce-821bb9f964bf",
              "name": "SECURITY",
              "code": "S01",
              "description": "-",
              "is_active": 1,
              "version": 1,
              "created_by": 1,
              "updated_by": 1,
              "deleted_by": null,
              "created_at": "2023-3-20 09:49:30",
              "updated_at": "2023-3-20 09:50:45",
              "deleted_at": null
            }
          ]',true);
          foreach ($datas as $data) {
            $data['created_at'] = ($data['created_at']!=null) ? Carbon::parse($data['created_at'])->subHours(7)->timestamp : null;
            $data['updated_at'] = ($data['updated_at']!=null) ? Carbon::parse($data['updated_at'])->subHours(7)->timestamp : null;
            $data['deleted_at'] = ($data['deleted_at']!=null) ? Carbon::parse($data['deleted_at'])->subHours(7)->timestamp : null;
            AssetCategory::create($data);
          }
          DB::select("SELECT setval('asset_categories_id_seq', 6, true)");
    }
}
