<?php

namespace Database\Seeders\Backup;

use App\Models\ManagerIsInChargeOfSite;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ManagerIsInChargeOfSiteSeeder extends Seeder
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
              "manager_id": 1,
              "site_id": 1
            },
            {
              "manager_id": 1,
              "site_id": 2
            },
            {
              "manager_id": 1,
              "site_id": 3
            },
            {
              "manager_id": 1,
              "site_id": 4
            },
            {
              "manager_id": 2,
              "site_id": 1
            },
            {
              "manager_id": 2,
              "site_id": 2
            },
            {
              "manager_id": 2,
              "site_id": 3
            },
            {
              "manager_id": 2,
              "site_id": 4
            },
            {
              "manager_id": 3,
              "site_id": 1
            },
            {
              "manager_id": 3,
              "site_id": 2
            },
            {
              "manager_id": 3,
              "site_id": 3
            },
            {
              "manager_id": 3,
              "site_id": 4
            },
            {
              "manager_id": 4,
              "site_id": 1
            },
            {
              "manager_id": 4,
              "site_id": 2
            },
            {
              "manager_id": 4,
              "site_id": 3
            },
            {
              "manager_id": 4,
              "site_id": 4
            },
            {
              "manager_id": 5,
              "site_id": 2
            },
            {
              "manager_id": 5,
              "site_id": 3
            },
            {
              "manager_id": 5,
              "site_id": 4
            },
            {
              "manager_id": 6,
              "site_id": 2
            },
            {
              "manager_id": 6,
              "site_id": 3
            },
            {
              "manager_id": 6,
              "site_id": 4
            },
            {
              "manager_id": 7,
              "site_id": 2
            },
            {
              "manager_id": 7,
              "site_id": 3
            },
            {
              "manager_id": 7,
              "site_id": 4
            },
            {
              "manager_id": 8,
              "site_id": 2
            },
            {
              "manager_id": 8,
              "site_id": 3
            },
            {
              "manager_id": 8,
              "site_id": 4
            },
            {
              "manager_id": 10,
              "site_id": 1
            },
            {
              "manager_id": 11,
              "site_id": 1
            },
            {
              "manager_id": 3,
              "site_id": 5
            },
            {
              "manager_id": 1,
              "site_id": 5
            },
            {
              "manager_id": 2,
              "site_id": 5
            },
            {
              "manager_id": 4,
              "site_id": 5
            },
            {
              "manager_id": 3,
              "site_id": 7
            },
            {
              "manager_id": 4,
              "site_id": 7
            },
            {
              "manager_id": 2,
              "site_id": 7
            },
            {
              "manager_id": 1,
              "site_id": 7
            },
            {
              "manager_id": 35,
              "site_id": 8
            },
            {
              "manager_id": 38,
              "site_id": 1
            },
            {
              "manager_id": 1,
              "site_id": 9
            },
            {
              "manager_id": 3,
              "site_id": 9
            },
            {
              "manager_id": 39,
              "site_id": 9
            },
            {
              "manager_id": 40,
              "site_id": 1
            },
            {
              "manager_id": 41,
              "site_id": 1
            },
            {
              "manager_id": 35,
              "site_id": 1
            },
            {
              "manager_id": 1,
              "site_id": 10
            },
            {
              "manager_id": 3,
              "site_id": 10
            },
            {
              "manager_id": 4,
              "site_id": 10
            },
            {
              "manager_id": 2,
              "site_id": 10
            },
            {
              "manager_id": 49,
              "site_id": 1
            },
            {
              "manager_id": 49,
              "site_id": 4
            },
            {
              "manager_id": 49,
              "site_id": 3
            },
            {
              "manager_id": 49,
              "site_id": 2
            },
            {
              "manager_id": 49,
              "site_id": 9
            },
            {
              "manager_id": 49,
              "site_id": 5
            }
          ]',true);
          foreach ($datas as $data) {
            ManagerIsInChargeOfSite::create($data);
          }
    }
}
