<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = [
            ['code' => 'it',      'name' => 'IT Department'],
            ['code' => 'hr',      'name' => 'HR Department'],
            ['code' => 'finance', 'name' => 'Finance Department'],
            ['code' => 'qa',      'name' => 'QA Department'],
            ['code' => 'qms',     'name' => 'QMS Department'],
        ];

        foreach ($departments as $dept) {
            Department::updateOrCreate(['code' => $dept['code']], $dept);
        }
    }
}
