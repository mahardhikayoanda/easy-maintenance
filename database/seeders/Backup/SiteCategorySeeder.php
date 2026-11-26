<?php

namespace Database\Seeders\Backup;

use App\Models\SiteCategory;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SiteCategorySeeder extends Seeder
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
              "uuid": "f78dfb56-21ea-11ed-af79-8afe827cb025",
              "name": "Salon / Klinik",
              "code": "SC-1",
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
              "id": 2,
              "uuid": "f78e5952-21ea-11ed-b859-8afe827cb025",
              "name": "Office Tower",
              "code": "SC-2",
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
              "uuid": "f78fe72c-21ea-11ed-9858-8afe827cb025",
              "name": "Hotel",
              "code": "SC-3",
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
              "uuid": "f7906292-21ea-11ed-b415-8afe827cb025",
              "name": "Rumah Sakit",
              "code": "SC-4",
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
              "id": 5,
              "uuid": "f79110b6-21ea-11ed-b836-8afe827cb025",
              "name": "Bengkel",
              "code": "SC-5",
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
              "id": 6,
              "uuid": "f7915008-21ea-11ed-a425-8afe827cb025",
              "name": "Pool Kendaraan",
              "code": "SC-6",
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
              "id": 7,
              "uuid": "f791ddb6-21ea-11ed-ac68-8afe827cb025",
              "name": "Manufaktur",
              "code": "SC-7",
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
              "id": 8,
              "uuid": "f7924a3a-21ea-11ed-85ae-8afe827cb025",
              "name": "Perkebunan / Pertanian",
              "code": "SC-8",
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
              "id": 9,
              "uuid": "f792ccf8-21ea-11ed-8726-8afe827cb025",
              "name": "Mining / Oil & Gas",
              "code": "SC-9",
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
              "id": 10,
              "uuid": "f7933012-21ea-11ed-8eb3-8afe827cb025",
              "name": "MICE",
              "code": "SC-10",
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
              "id": 11,
              "uuid": "98cca480-60c1-11ed-ac91-821bb9f964bf",
              "name": "Mall",
              "code": "-",
              "description": "-",
              "is_active": 1,
              "version": 0,
              "created_by": 1,
              "updated_by": 1,
              "deleted_by": null,
              "created_at": "2022-11-10 13:33:32",
              "updated_at": "2022-11-10 13:33:32",
              "deleted_at": null
            }
          ]',true);
          foreach ($datas as $data) {
            $data['created_at'] = ($data['created_at']!=null) ? Carbon::parse($data['created_at'])->subHours(7)->timestamp : null;
            $data['updated_at'] = ($data['updated_at']!=null) ? Carbon::parse($data['updated_at'])->subHours(7)->timestamp : null;
            $data['deleted_at'] = ($data['deleted_at']!=null) ? Carbon::parse($data['deleted_at'])->subHours(7)->timestamp : null;
            SiteCategory::create($data);
          }
          DB::select("SELECT setval('site_categories_id_seq',11, true)");
    }
}
