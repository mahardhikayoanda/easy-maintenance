<?php

namespace Database\Seeders\Backup;

use App\Models\Role;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $role_data = json_decode('[
            {
                "id": -1,
                "uuid": "744152f2-c2d0-4d5b-b58b-8c2823b12d8e",
                "name": "Site Admin",
                "code": "SA001",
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
              "id": 1,
              "uuid": "f5756de0-21ea-11ed-ad9c-8afe827cb025",
              "name": "Master Admin",
              "code": "R001",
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
              "uuid": "f5758c44-21ea-11ed-9d7a-8afe827cb025",
              "name": "Teknisi",
              "code": "R002",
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
              "uuid": "f5758d2a-21ea-11ed-8854-8afe827cb025",
              "name": "Manager 1 (Maxima Rei)",
              "code": "R003",
              "description": "",
              "is_active": 1,
              "version": 1,
              "created_by": null,
              "updated_by": 33,
              "deleted_by": null,
              "created_at": null,
              "updated_at": "2023-1-10 09:56:35",
              "deleted_at": null
            },
            {
              "id": 4,
              "uuid": "f5758dac-21ea-11ed-aa82-8afe827cb025",
              "name": "Manager 2 (Customer Site)",
              "code": "R004",
              "description": "",
              "is_active": 1,
              "version": 2,
              "created_by": null,
              "updated_by": 33,
              "deleted_by": null,
              "created_at": null,
              "updated_at": "2023-1-10 09:57:50",
              "deleted_at": null
            },
            {
              "id": 5,
              "uuid": "f5758e10-21ea-11ed-9419-8afe827cb025",
              "name": "Manager 3 (Customer Manager Viewer)",
              "code": "R004",
              "description": "",
              "is_active": 1,
              "version": 1,
              "created_by": null,
              "updated_by": 33,
              "deleted_by": null,
              "created_at": null,
              "updated_at": "2023-1-10 09:59:32",
              "deleted_at": null
            },
            {
              "id": 6,
              "uuid": "69cd70c2-9093-11ed-bd10-821bb9f964bf",
              "name": "Customer User",
              "code": "Cust. User",
              "description": null,
              "is_active": 1,
              "version": 0,
              "created_by": 33,
              "updated_by": 33,
              "deleted_by": null,
              "created_at": "2023-1-10 10:03:52",
              "updated_at": "2023-1-10 10:03:52",
              "deleted_at": null
            }
          ]',true);
          foreach ($role_data as $data) {
            $data['created_at'] = ($data['created_at']!=null) ? Carbon::parse($data['created_at'])->subHours(7)->timestamp : null;
            $data['updated_at'] = ($data['updated_at']!=null) ? Carbon::parse($data['updated_at'])->subHours(7)->timestamp : null;
            $data['deleted_at'] = ($data['deleted_at']!=null) ? Carbon::parse($data['deleted_at'])->subHours(7)->timestamp : null;
            Role::create($data);
          }
          DB::select("SELECT setval('roles_id_seq', 6, true)");
    }
}
