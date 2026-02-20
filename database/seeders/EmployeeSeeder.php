<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $employees = [
            [
                'name' => 'Amit Sharma',
                'email' => 'amit.sharma@company.com',
                'phone' => '9876543210',
                'department' => 'Engineering',
                'position' => 'Senior Developer',
                'date_of_joining' => '2018-03-15',
                'is_active' => true,
            ],
            [
                'name' => 'Priya Patel',
                'email' => 'priya.patel@company.com',
                'phone' => '9876543211',
                'department' => 'Design',
                'position' => 'UI/UX Lead',
                'date_of_joining' => '2019-07-01',
                'is_active' => true,
            ],
            [
                'name' => 'Rahul Verma',
                'email' => 'rahul.verma@company.com',
                'phone' => '9876543212',
                'department' => 'Engineering',
                'position' => 'Tech Lead',
                'date_of_joining' => '2016-01-10',
                'is_active' => true,
            ],
            [
                'name' => 'Sneha Gupta',
                'email' => 'sneha.gupta@company.com',
                'phone' => '9876543213',
                'department' => 'HR',
                'position' => 'HR Manager',
                'date_of_joining' => '2020-11-20',
                'is_active' => true,
            ],
            [
                'name' => 'Vikram Singh',
                'email' => 'vikram.singh@company.com',
                'phone' => '9876543214',
                'department' => 'Marketing',
                'position' => 'Marketing Head',
                'date_of_joining' => '2017-05-25',
                'is_active' => false,
            ],
            [
                'name' => 'Ananya Reddy',
                'email' => 'ananya.reddy@company.com',
                'phone' => '9876543215',
                'department' => 'Engineering',
                'position' => 'Junior Developer',
                'date_of_joining' => '2023-09-01',
                'is_active' => true,
            ],
            [
                'name' => 'Karan Mehta',
                'email' => 'karan.mehta@company.com',
                'phone' => '9876543216',
                'department' => 'Finance',
                'position' => 'Finance Analyst',
                'date_of_joining' => '2019-02-14',
                'is_active' => true,
            ],
            [
                'name' => 'Deepika Nair',
                'email' => 'deepika.nair@company.com',
                'phone' => '9876543217',
                'department' => 'Engineering',
                'position' => 'QA Engineer',
                'date_of_joining' => '2021-06-30',
                'is_active' => false,
            ],
            [
                'name' => 'Arjun Kumar',
                'email' => 'arjun.kumar@company.com',
                'phone' => '9876543218',
                'department' => 'Operations',
                'position' => 'Operations Manager',
                'date_of_joining' => '2015-08-12',
                'is_active' => true,
            ],
            [
                'name' => 'Meera Joshi',
                'email' => 'meera.joshi@company.com',
                'phone' => '9876543219',
                'department' => 'Design',
                'position' => 'Graphic Designer',
                'date_of_joining' => '2024-01-15',
                'is_active' => true,
            ],
        ];

        foreach ($employees as $employee) {
            Employee::create($employee);
        }
    }
}
