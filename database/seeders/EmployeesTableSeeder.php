<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Seeder;

class EmployeesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $employees = [
            [
                'name' => 'Alice Johnson',
                'email' => 'alice@example.com',
                'position' => 'Software Engineer',
                'department' => 'Engineering',
                'salary' => 95000,
                'hire_date' => '2022-04-15',
            ],
            [
                'name' => 'Brian Lee',
                'email' => 'brian@example.com',
                'position' => 'Product Manager',
                'department' => 'Product',
                'salary' => 105000,
                'hire_date' => '2021-11-02',
            ],
            [
                'name' => 'Carla Diaz',
                'email' => 'carla@example.com',
                'position' => 'UX Designer',
                'department' => 'Design',
                'salary' => 88000,
                'hire_date' => '2023-02-10',
            ],
            [
                'name' => 'Deepak Sharma',
                'email' => 'deepak@example.com',
                'position' => 'Data Analyst',
                'department' => 'Analytics',
                'salary' => 82000,
                'hire_date' => '2020-07-28',
            ],
            [
                'name' => 'Ella Chen',
                'email' => 'ella@example.com',
                'position' => 'HR Specialist',
                'department' => 'People',
                'salary' => 76000,
                'hire_date' => '2019-09-12',
            ],
        ];

        foreach ($employees as $employee) {
            Employee::updateOrCreate(
                ['email' => $employee['email']],
                $employee
            );
        }
    }
}
