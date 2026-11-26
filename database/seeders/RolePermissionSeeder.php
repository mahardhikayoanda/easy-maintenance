<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\RolePermission;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Get all permissions count dynamically
        $totalPermissions = Permission::count();

        // Assign all permissions to Master Admin role (id = 1)
        for ($i = 1; $i <= $totalPermissions; $i++) {
            RolePermission::insert([
                'role_id' => 1,
                'permission_id' => $i,
            ]);
        }
    }
}
