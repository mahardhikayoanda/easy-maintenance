<?php

namespace Database\Seeders;

use App\Helpers\Generate;
use App\Models\Permission;
use App\Models\Role;
use App\Models\RolePermission;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class ResetRolePermissionAndPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // PERISSION SEEDER
        DB::select('TRUNCATE TABLE role_permissions');
        DB::select('TRUNCATE TABLE permissions RESTART IDENTITY CASCADE');

        $permissions = config('permission');

        foreach ($permissions as $permission) {
            Permission::create([
                'uuid' => Generate::uuid(),
                'module_key' => Generate::toSnakeCase( strtolower($permission['module_name']) . " " . strtolower($permission['permission_name']) ),
                'module_name' => $permission['module_name'],
                'permission_name' => $permission['permission_name'],
            ]);
        }

        // ROLE PERMISSION SEEDER
        // default role permission from prod
        $path = database_path('seeders/sql/change_permission_id_order.sql');
        $sql = File::get($path);
        DB::unprepared($sql);
        
        
        // sementara nyalain semua untuk security dan housekeeping (nanti perlu dipisah per role)
        $totalPermissions = Permission::count();
        for ($i = 1; $i <= $totalPermissions; $i++) {
            RolePermission::insert([
                'role_id' => 1,
                'permission_id' => $i,
            ]);

            RolePermission::insert([
                'role_id' => 3,
                'permission_id' => $i,
            ]);
        }

        $security_modules = [
            'User',
            'Role',
            'Site',
            'Area',
            'Security',
            'Site Security',
            'Security Site Manager',
            'Security Check Up Item',
            'Security Check Up Template',
            'Security Area Location',
            'Security Area',
            'Area Security',
            'Security Visitor Card',
            'Security Visitor',
            'Patrol',
            'Patrol Schedule',
            'Patrol Schedule Area',
            'Patrol Complaint',
            'Patrol Complaint Area',
            'Security Complaint',
            'Security Incident Report',
            'Security Attendance Report',
        ];
        $security_permissions = Permission::whereIn('module_name', $security_modules)->get();
        foreach ($security_permissions as $item){
            RolePermission::insert([
                'role_id' => 7,
                'permission_id' => $item->id,
            ]);
        }

        $housekeeping_modules = [
            'User',
            'Role',
            'Site',
            'Area',
            'Housekeeping',
            'Site Housekeeping',
            'Housekeeping Site Manager',
            'Housekeeping Check Up Item',
            'Housekeeping Check Up Template',
            'Housekeeping Area Location',
            'Housekeeping Area',
            'Area Housekeeping',
            'Housekeeping Visitor Card',
            'Housekeeping Visitor',
            'Upkeep',
            'Upkeep Schedule',
            'Upkeep Schedule Area',
            'Upkeep Complaint',
            'Housekeeping Complaint',
            'Housekeeping Incident Report',
            'Housekeeping Attendance Report',
        ];
        $housekeeping_permissions = Permission::whereIn('module_name', $housekeeping_modules)->get();
        foreach ($housekeeping_permissions as $item){
            RolePermission::insert([
                'role_id' => 8,
                'permission_id' => $item->id,
            ]);
        }
    }
}
