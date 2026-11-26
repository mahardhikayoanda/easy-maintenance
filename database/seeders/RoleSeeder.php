<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;
use App\Helpers\Generate;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $roles = [
            [
                'id' => -1,
                'uuid' => Generate::uuid(),
                'name' => 'Site Admin',
                'code' => 'SA001',
                'description' => '',
                'is_editable' => false
            ],
            [
                'id' => -2,
                'uuid' => Generate::uuid(),
                'name' => 'Customer Service',
                'code' => null,
                'description' => '',
                'is_editable' => false
            ],
            [
                'id' => 1,
                'uuid' => Generate::uuid(),
                'name' => 'Master Admin',
                'code' => 'R001',
                'description' => '',
                'is_editable' => false
            ],
            [
                'id' => 2,
                'uuid' => Generate::uuid(),
                'name' => 'Teknisi',
                'code' => 'R002',
                'description' => '',
                'is_editable' => false
            ],
            [
                'id' => 3,
                'uuid' => Generate::uuid(),
                'name' => 'Manager 1 (Maxima Rei)',
                'code' => 'R003',
                'description' => '',
                'is_editable' => false
            ],
            [
                'id' => 4,
                'uuid' => Generate::uuid(),
                'name' => 'Manager 2 (Customer Site)',
                'code' => 'R004',
                'description' => '',
                'is_editable' => false
            ],
            [
                'id' => 5,
                'uuid' => Generate::uuid(),
                'name' => 'Manager 3 SPV Engineering',
                'code' => 'R005',
                'description' => '',
                'is_editable' => false
            ],
            [
                'id' => 6,
                'uuid' => Generate::uuid(),
                'name' => 'Customer User',
                'code' => 'Cust. User',
                'description' => '',
                'is_editable' => false
            ],
            [
                'id' => 7,
                'uuid' => Generate::uuid(),
                'name' => 'Security',
                'code' => 'R007',
                'description' => '',
                'is_editable' => false
            ],
            [
                'id' => 8,
                'uuid' => Generate::uuid(),
                'name' => 'Housekeeping',
                'code' => 'R008',
                'description' => '',
                'is_editable' => false
            ],
        ];

        foreach ($roles as $role) {
            $stored_name = Role::where('name', $role['name'])->first();
            $stored_code = Role::where('code', $role['code'])->first();

            if (!$stored_name and !$stored_code) {
                unset($role['id']);
                Role::insert($role);
            }
        }
    }
}
