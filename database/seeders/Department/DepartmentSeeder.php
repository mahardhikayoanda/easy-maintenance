<?php

namespace Database\Seeders\Department;

use App\Models\Department\Department;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = [
            [
                'name' => 'Engineering',
                'code' => 'engineering',
                'description' => 'This department is responsible for engineering tasks.'
            ],
            [
                'name' => 'Security',
                'code' => 'security',
                'description' => 'This department is responsible for security tasks.'
            ],
            [
                'name' => 'Housekeeping',
                'code' => 'housekeeping',
                'description' => 'This department is responsible for housekeeping tasks.'
            ]
        ];

        foreach($departments as $department) {
            app('StoreDepartmentService')->execute([
                'name' => $department['name'],
                'code' => $department['code'],
                'description' => $department['description']
            ]);
        }
    }
}
