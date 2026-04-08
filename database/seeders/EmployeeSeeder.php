<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $employees = [
            ['schedule_id' => 1, 'department_id' => 2, 'designation_id' => 1, 'firstname' => 'Rishabh', 'lastname' => 'Kunal', 'unique_id' => 'EMP-20230811-001', 'email' => 'rishabh@gmail.com', 'phone' => '+91 9876543210', 'address' => 'India, Delhi', 'dob' => '2004-01-01', 'gender' => 2, 'religion' => 1, 'marital' => 2, 'status' => 1 ],
            ['schedule_id' => 1, 'department_id' => 5, 'designation_id' => 2, 'firstname' => 'Aditya', 'lastname' => 'singh', 'unique_id' => 'EMP-20230811-002', 'email' => 'aditya@gmail.com', 'phone' => '+91 8745741101', 'address' => 'India,Mumbai ', 'dob' => '2003-02-01', 'gender' => 2, 'religion' => 1, 'marital' => 2, 'status' => 1 ],
            ['schedule_id' => 1, 'department_id' => 6, 'designation_id' => 3, 'firstname' => 'Shivam', 'lastname' => 'Dube', 'unique_id' => 'EMP-20230811-003', 'email' => 'shivam007@email.com', 'phone' => '+91 9168894774', 'address' => 'India,Gurgaon ', 'dob' => '2002-03-06', 'gender' => 1, 'religion' => 1, 'marital' => 2, 'status' => 1 ],
        ];

        foreach ($employees as $employee) {
            Employee::create($employee);
        }
    }
}

