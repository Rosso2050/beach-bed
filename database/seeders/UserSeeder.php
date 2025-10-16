<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create Admin User
        User::create([
            'name' => 'مدير النظام',
            'email' => 'admin@company.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'phone' => '01234567890',
            'is_active' => true,
        ]);

        // Create Accountant User
        User::create([
            'name' => 'محاسب الشركة',
            'email' => 'accountant@company.com',
            'password' => Hash::make('password123'),
            'role' => 'accountant',
            'phone' => '01234567891',
            'is_active' => true,
        ]);

        // Create Sales Representative
        User::create([
            'name' => 'مندوب المبيعات الأول',
            'email' => 'sales1@company.com',
            'password' => Hash::make('password123'),
            'role' => 'sales_rep',
            'phone' => '01234567892',
            'is_active' => true,
        ]);

        // Create Employee
        User::create([
            'name' => 'موظف عام',
            'email' => 'employee@company.com',
            'password' => Hash::make('password123'),
            'role' => 'employee',
            'phone' => '01234567893',
            'is_active' => true,
        ]);

        // Create additional sample users
        $users = [
            [
                'name' => 'أحمد محمد',
                'email' => 'ahmed@company.com',
                'role' => 'sales_rep',
                'phone' => '01111111111',
            ],
            [
                'name' => 'فاطمة علي',
                'email' => 'fatima@company.com',
                'role' => 'accountant',
                'phone' => '01222222222',
            ],
            [
                'name' => 'محمود حسن',
                'email' => 'mahmoud@company.com',
                'role' => 'employee',
                'phone' => '01333333333',
            ],
        ];

        foreach ($users as $userData) {
            User::create(array_merge($userData, [
                'password' => Hash::make('password123'),
                'is_active' => true,
            ]));
        }
    }
}
