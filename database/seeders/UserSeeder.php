<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Tenant User',
                'email' => 'tenant@example.com',
                'role' => 'tenant',
                'password' => Hash::make('password'),
            ],
            [
                'name' => 'Landlord User',
                'email' => 'landlord@example.com',
                'role' => 'landlord',
                'password' => Hash::make('password'),
            ],
            [
                'name' => 'Logistic Partner',
                'email' => 'logistic@example.com',
                'role' => 'logistic',
                'password' => Hash::make('password'),
            ],
            [
                'name' => 'Admin User',
                'email' => 'admin@example.com',
                'role' => 'admin',
                'password' => Hash::make('password'),
            ],
        ];

        foreach ($users as $data) {
            User::updateOrCreate(
                ['email' => $data['email']],
                $data
            );
        }
    }
}
