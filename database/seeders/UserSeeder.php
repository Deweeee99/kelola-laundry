<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin',
                'username' => 'admin',
                'password'=> Hash::make('1234'),
                'role' => 'admin'
            ],
            [
                'name' => 'waiter',
                'username' => 'waiter',
                'password'=> Hash::make('1234'),
                'role' => 'waiter'
            ],
            [
                'name' => 'kasir',
                'username' => 'kasir',
                'password'=> Hash::make('1234'),
                'role' => 'admin'
            ],
            [
                'name' => 'owner',
                'username' => 'owner',
                'password'=> Hash::make('1234'),
                'role' => 'owner'
            ],
        ];
        foreach ($users as $user) {
            \App\Models\User::create($user);
        }
    }
}
