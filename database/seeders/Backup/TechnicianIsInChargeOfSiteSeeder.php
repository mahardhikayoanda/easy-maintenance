<?php

namespace Database\Seeders\Backup;

use App\Models\TechnicianIsInChargeOfSite;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TechnicianIsInChargeOfSiteSeeder extends Seeder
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
              "technician_id": 12,
              "site_id": 4
            },
            {
              "technician_id": 27,
              "site_id": 1
            },
            {
              "technician_id": 28,
              "site_id": 1
            },
            {
              "technician_id": 29,
              "site_id": 1
            },
            {
              "technician_id": 30,
              "site_id": 1
            },
            {
              "technician_id": 31,
              "site_id": 1
            },
            {
              "technician_id": 32,
              "site_id": 1
            },
            {
              "technician_id": 13,
              "site_id": 4
            },
            {
              "technician_id": 16,
              "site_id": 4
            },
            {
              "technician_id": 16,
              "site_id": 3
            },
            {
              "technician_id": 19,
              "site_id": 2
            },
            {
              "technician_id": 20,
              "site_id": 2
            },
            {
              "technician_id": 12,
              "site_id": 3
            },
            {
              "technician_id": 13,
              "site_id": 3
            },
            {
              "technician_id": 36,
              "site_id": 4
            },
            {
              "technician_id": 36,
              "site_id": 2
            },
            {
              "technician_id": 34,
              "site_id": 8
            },
            {
              "technician_id": 37,
              "site_id": 5
            },
            {
              "technician_id": 37,
              "site_id": 4
            },
            {
              "technician_id": 28,
              "site_id": 4
            },
            {
              "technician_id": 20,
              "site_id": 1
            },
            {
              "technician_id": 44,
              "site_id": 2
            },
            {
              "technician_id": 28,
              "site_id": 2
            },
            {
              "technician_id": 19,
              "site_id": 3
            },
            {
              "technician_id": 37,
              "site_id": 10
            },
            {
              "technician_id": 46,
              "site_id": 10
            },
            {
              "technician_id": 45,
              "site_id": 10
            },
            {
              "technician_id": 37,
              "site_id": 1
            },
            {
              "technician_id": 46,
              "site_id": 1
            },
            {
              "technician_id": 45,
              "site_id": 1
            },
            {
              "technician_id": 13,
              "site_id": 2
            }
          ]',true);
          foreach ($datas as $data) {
          TechnicianIsInChargeOfSite::create($data);
          }
    }
}
