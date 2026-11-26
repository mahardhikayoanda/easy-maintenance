<?php

namespace Database\Seeders\Backup;

use App\Models\SiteAssetImage;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SiteAssetImageSeeder extends Seeder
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
              "uuid": "35791402-3d50-11ed-a7a7-8afe827cb025",
              "site_asset_id": 361,
              "photo_id": 769,
              "name": "MAmrrOEkvelPDdMosmuoZqABb",
              "code": null,
              "address": null,
              "is_active": 0,
              "version": 0,
              "created_by": 33,
              "updated_by": 33,
              "deleted_by": 1,
              "created_at": "2022-9-26 11:03:42",
              "updated_at": "2023-3-4 14:54:34",
              "deleted_at": "2023-03-04 14:54:34"
            },
            {
              "id": 2,
              "uuid": "e969ccde-ba61-11ed-8346-821bb9f964bf",
              "site_asset_id": 790,
              "photo_id": 23210,
              "name": "ljFZMFXJjeMdxxkTrkMoTyzdV",
              "code": null,
              "address": null,
              "is_active": 0,
              "version": 0,
              "created_by": 1,
              "updated_by": 1,
              "deleted_by": 1,
              "created_at": "2023-3-4 14:55:20",
              "updated_at": "2023-3-5 12:48:00",
              "deleted_at": "2023-03-05 12:48:00"
            },
            {
              "id": 3,
              "uuid": "667a5b5a-bb19-11ed-a50f-821bb9f964bf",
              "site_asset_id": 434,
              "photo_id": 23272,
              "name": "MZixWyYjpcEaWPZwNQzSCUTqE",
              "code": null,
              "address": null,
              "is_active": 0,
              "version": 0,
              "created_by": 1,
              "updated_by": 1,
              "deleted_by": 1,
              "created_at": "2023-3-5 12:48:48",
              "updated_at": "2023-3-5 12:49:20",
              "deleted_at": "2023-03-05 12:49:20"
            },
            {
              "id": 4,
              "uuid": "86c90370-bb19-11ed-810e-821bb9f964bf",
              "site_asset_id": 434,
              "photo_id": 23273,
              "name": "EkpHWJHNOWvdlEAFsEbZagWVp",
              "code": null,
              "address": null,
              "is_active": 0,
              "version": 0,
              "created_by": 1,
              "updated_by": 1,
              "deleted_by": 1,
              "created_at": "2023-3-5 12:49:42",
              "updated_at": "2023-5-14 21:01:24",
              "deleted_at": "2023-05-14 21:01:24"
            },
            {
              "id": 5,
              "uuid": "1c65b52e-db48-11ed-be2a-821bb9f964bf",
              "site_asset_id": 248,
              "photo_id": 29670,
              "name": "yxUZPdrZnzeCrqtuFkiWduBwC",
              "code": null,
              "address": null,
              "is_active": 0,
              "version": 0,
              "created_by": 1,
              "updated_by": 1,
              "deleted_by": 1,
              "created_at": "2023-4-15 11:43:47",
              "updated_at": "2023-5-14 21:01:29",
              "deleted_at": "2023-05-14 21:01:29"
            },
            {
              "id": 6,
              "uuid": "fdb60e2e-f25f-11ed-865a-821bb9f964bf",
              "site_asset_id": 248,
              "photo_id": 32286,
              "name": "KMQxxCrdWRpXblbrpPRkvGPfO",
              "code": null,
              "address": null,
              "is_active": 0,
              "version": 0,
              "created_by": 1,
              "updated_by": 1,
              "deleted_by": 1,
              "created_at": "2023-5-14 21:02:41",
              "updated_at": "2023-5-14 21:02:59",
              "deleted_at": "2023-05-14 21:02:59"
            }
          ]',true);
          foreach ($datas as $data) {
            $data['created_at'] = ($data['created_at']!=null) ? Carbon::parse($data['created_at'])->subHours(7)->timestamp : null;
            $data['updated_at'] = ($data['updated_at']!=null) ? Carbon::parse($data['updated_at'])->subHours(7)->timestamp : null;
            $data['deleted_at'] = ($data['deleted_at']!=null) ? Carbon::parse($data['deleted_at'])->subHours(7)->timestamp : null;
            SiteAssetImage::create($data);
          }
          DB::select("SELECT setval('site_asset_images_id_seq', 6, true)");
    }
}
