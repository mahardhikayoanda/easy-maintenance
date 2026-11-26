<?php

namespace Database\Seeders\Backup;

use App\Models\Role;
use App\Models\UserRole;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserRoleSeeder extends Seeder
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
              "user_id": 5,
              "role_id": 5
            },
            {
              "user_id": 6,
              "role_id": 5
            },
            {
              "user_id": 7,
              "role_id": 4
            },
            {
              "user_id": 9,
              "role_id": 3
            },
            {
              "user_id": 14,
              "role_id": 2
            },
            {
              "user_id": 15,
              "role_id": 2
            },
            {
              "user_id": 17,
              "role_id": 2
            },
            {
              "user_id": 18,
              "role_id": 2
            },
            {
              "user_id": 21,
              "role_id": 2
            },
            {
              "user_id": 22,
              "role_id": 2
            },
            {
              "user_id": 23,
              "role_id": 2
            },
            {
              "user_id": 24,
              "role_id": 2
            },
            {
              "user_id": 25,
              "role_id": 2
            },
            {
              "user_id": 26,
              "role_id": 2
            },
            {
              "user_id": 33,
              "role_id": 1
            },
            {
              "user_id": 34,
              "role_id": 2
            },
            {
              "user_id": 35,
              "role_id": 3
            },
            {
              "user_id": 8,
              "role_id": 4
            },
            {
              "user_id": 27,
              "role_id": 2
            },
            {
              "user_id": 19,
              "role_id": 2
            },
            {
              "user_id": 12,
              "role_id": 2
            },
            {
              "user_id": 1,
              "role_id": 3
            },
            {
              "user_id": 2,
              "role_id": 4
            },
            {
              "user_id": 3,
              "role_id": 3
            },
            {
              "user_id": 29,
              "role_id": 2
            },
            {
              "user_id": 32,
              "role_id": 2
            },
            {
              "user_id": 13,
              "role_id": 2
            },
            {
              "user_id": 20,
              "role_id": 2
            },
            {
              "user_id": 30,
              "role_id": 2
            },
            {
              "user_id": 16,
              "role_id": 2
            },
            {
              "user_id": 31,
              "role_id": 2
            },
            {
              "user_id": 4,
              "role_id": 3
            },
            {
              "user_id": 28,
              "role_id": 2
            },
            {
              "user_id": 38,
              "role_id": 4
            },
            {
              "user_id": 37,
              "role_id": 2
            },
            {
              "user_id": 39,
              "role_id": 4
            },
            {
              "user_id": 11,
              "role_id": 4
            },
            {
              "user_id": 10,
              "role_id": 4
            },
            {
              "user_id": 40,
              "role_id": 4
            },
            {
              "user_id": 41,
              "role_id": 6
            },
            {
              "user_id": 43,
              "role_id": 4
            },
            {
              "user_id": 42,
              "role_id": 4
            },
            {
              "user_id": 44,
              "role_id": 2
            },
            {
              "user_id": 46,
              "role_id": 2
            },
            {
              "user_id": 45,
              "role_id": 2
            },
            {
              "user_id": 36,
              "role_id": 2
            },
            {
              "user_id": 47,
              "role_id": 2
            },
            {
              "user_id": 48,
              "role_id": 2
            },
            {
              "user_id": 49,
              "role_id": 3
            }
          ]',true);
          foreach ($datas as $data) {
            UserRole::create($data);
          }
    }
}
