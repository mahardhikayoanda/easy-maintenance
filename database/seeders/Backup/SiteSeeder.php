<?php

namespace Database\Seeders\Backup;

use App\Models\Site;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SiteSeeder extends Seeder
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
              "uuid": "f7984b2e-21ea-11ed-9bf2-8afe827cb025",
              "site_category_id": 3,
              "photo_id": 38,
              "name": "Hotel Indonesia Kempinski Jakarta",
              "code": "-",
              "address": "MH. Thamrin, Jl - Jakarta",
              "description": "Grand Indonesia",
              "is_active": 1,
              "version": 2,
              "created_by": null,
              "updated_by": 33,
              "deleted_by": null,
              "created_at": null,
              "updated_at": "2022-9-2 16:18:52",
              "deleted_at": null
            },
            {
              "id": 4,
              "uuid": "f79a1170-21ea-11ed-9b69-8afe827cb025",
              "site_category_id": 10,
              "photo_id": 39,
              "name": "Kasablanka Hall",
              "code": "-",
              "address": "Kota Kasablanka",
              "description": "Tamam Wahana",
              "is_active": 1,
              "version": 2,
              "created_by": null,
              "updated_by": 33,
              "deleted_by": null,
              "created_at": null,
              "updated_at": "2022-9-2 16:20:58",
              "deleted_at": null
            },
            {
              "id": 3,
              "uuid": "f7990d02-21ea-11ed-b9d9-8afe827cb025",
              "site_category_id": 10,
              "photo_id": 40,
              "name": "Sutera Hall",
              "code": "-",
              "address": "Alam Sutera, Jl",
              "description": "Tamam Wahana",
              "is_active": 1,
              "version": 1,
              "created_by": null,
              "updated_by": 33,
              "deleted_by": null,
              "created_at": null,
              "updated_at": "2022-9-2 16:22:19",
              "deleted_at": null
            },
            {
              "id": 2,
              "uuid": "f798a9fc-21ea-11ed-a95a-8afe827cb025",
              "site_category_id": 10,
              "photo_id": 41,
              "name": "Upper Room",
              "code": "-",
              "address": "JPCC Anex Building, Jl. Irian No.9 Gondangdia, Jakarta Pusat",
              "description": "Tamam Wahana",
              "is_active": 1,
              "version": 2,
              "created_by": null,
              "updated_by": 33,
              "deleted_by": null,
              "created_at": null,
              "updated_at": "2022-9-2 16:32:39",
              "deleted_at": null
            },
            {
              "id": 5,
              "uuid": "334c1b96-3997-11ed-8053-8afe827cb025",
              "site_category_id": 2,
              "photo_id": 378,
              "name": "APL Tower",
              "code": "-",
              "address": "Grogol Petamburan",
              "description": "Agung Podomoro Land",
              "is_active": 1,
              "version": 0,
              "created_by": 3,
              "updated_by": 3,
              "deleted_by": null,
              "created_at": "2022-9-21 17:21:48",
              "updated_at": "2022-9-21 17:21:48",
              "deleted_at": null
            },
            {
              "id": 6,
              "uuid": "58a223f4-3997-11ed-a2c5-8afe827cb025",
              "site_category_id": 2,
              "photo_id": 379,
              "name": "APL Tower",
              "code": "-",
              "address": "Grogol Petamburan",
              "description": "Agung Podomoro Land",
              "is_active": 0,
              "version": 0,
              "created_by": 3,
              "updated_by": 3,
              "deleted_by": 33,
              "created_at": "2022-9-21 17:22:50",
              "updated_at": "2022-9-21 17:24:58",
              "deleted_at": "2022-09-21 17:24:58"
            },
            {
              "id": 8,
              "uuid": "af586cba-3d4f-11ed-a96b-8afe827cb025",
              "site_category_id": 3,
              "photo_id": 768,
              "name": "devHotelsite",
              "code": "dev",
              "address": "devSite",
              "description": "dev",
              "is_active": 1,
              "version": 0,
              "created_by": 33,
              "updated_by": 33,
              "deleted_by": null,
              "created_at": "2022-9-26 10:59:57",
              "updated_at": "2022-9-26 10:59:57",
              "deleted_at": null
            },
            {
              "id": 9,
              "uuid": "bf2a5ac8-60c1-11ed-9a66-821bb9f964bf",
              "site_category_id": 11,
              "photo_id": 7507,
              "name": "CSB MALL",
              "code": "-",
              "address": "Komp. Chelsea Blue Ruko 9 - 10, Jl. DR. Cipto Mangunkusumo No.26, Pekiringan, Kec. Kesambi, Kota Cirebon, Jawa Barat 45131",
              "description": null,
              "is_active": 1,
              "version": 0,
              "created_by": 1,
              "updated_by": 1,
              "deleted_by": null,
              "created_at": "2022-11-10 13:34:37",
              "updated_at": "2022-11-10 13:34:37",
              "deleted_at": null
            },
            {
              "id": 7,
              "uuid": "f6473e20-3d41-11ed-b1f0-8afe827cb025",
              "site_category_id": 4,
              "photo_id": 732,
              "name": "RS MITRA KELUARGA BEKASI TIMUR",
              "code": "-",
              "address": "Jalan Pengasinan, Rawa Semut, Margahayu, Bekasi Timur, Jawa Barat 17113",
              "description": null,
              "is_active": 0,
              "version": 0,
              "created_by": 1,
              "updated_by": 1,
              "deleted_by": 3,
              "created_at": "2022-9-26 09:21:43",
              "updated_at": "2023-1-25 08:58:23",
              "deleted_at": "2023-01-25 08:58:23"
            },
            {
              "id": 10,
              "uuid": "d64a5edc-c6ca-11ed-991c-821bb9f964bf",
              "site_category_id": 2,
              "photo_id": 25693,
              "name": "MAXIMA REI OFFICE",
              "code": "MX01",
              "address": "Palem Ganda Asri2, Rukan Cluster CC Blok A1 No. 32, Karang Tengah, Kota Tangerang.",
              "description": "-",
              "is_active": 1,
              "version": 0,
              "created_by": 1,
              "updated_by": 1,
              "deleted_by": null,
              "created_at": "2023-3-20 09:56:39",
              "updated_at": "2023-3-20 09:56:39",
              "deleted_at": null
            }
          ]',true);
          foreach ($datas as $data) {
            $data['created_at'] = ($data['created_at']!=null) ? Carbon::parse($data['created_at'])->subHours(7)->timestamp : null;
            $data['updated_at'] = ($data['updated_at']!=null) ? Carbon::parse($data['updated_at'])->subHours(7)->timestamp : null;
            $data['deleted_at'] = ($data['deleted_at']!=null) ? Carbon::parse($data['deleted_at'])->subHours(7)->timestamp : null;
            Site::create($data);
          }
          DB::select("SELECT setval('sites_id_seq', 10, true)");
    }
}
