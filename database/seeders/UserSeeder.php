<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder{
    /**
     * Run the database seeds.
     */
    public function run(): void {
        //
        $users = [
            [ 'role_id' => 1, 'name' => 'Rishabh', 'email' => 'rishabh@gmail.com', 'phone' => '+91 9876543210', 'status' => 1, 'password' => Hash::make('admin') ],
            [ 'role_id' => 1, 'name' => 'Aditya', 'email' => 'aditya@gmail.com', 'phone' => '+91 8745741101', 'status' => 1, 'password' => Hash::make('admin@123') ],
            [ 'role_id' => 1, 'name' => 'Shivam', 'email' => 'shivam@gmail.com', 'phone' => '+91 9168894774', 'status' => 1, 'password' => Hash::make('shivam@123') ],
            [ 'role_id' => 2, 'name' => 'Tony Stark', 'email' => 'tony@stark.com', 'phone' => '+91 91234567890', 'status' => 1, 'password' => Hash::make('tony@123') ],
            [ 'role_id' => 3, 'name' => 'John Doe', 'email' => 'admin@email.com', 'phone' => '+91 91234567891', 'status' => 1, 'password' => Hash::make('wind@123') ],
            [ 'role_id' => 3, 'name' => 'Jane Smith', 'email' => 'jsmith@email.com', 'phone' => '+91 91234567892', 'status' => 1, 'password' => Hash::make('jsmith@123') ],
            [ 'role_id' => 4, 'name' => 'John Smith', 'email' => 'john@email.com', 'phone' => '+91 91234567893', 'status' => 1, 'password' => Hash::make('john@123') ],
            [ 'role_id' => 5, 'name' => 'James Brown', 'email' => 'james@email.com', 'phone' => '+91 91234567894', 'status' => 1, 'password' => Hash::make('james@123') ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}
