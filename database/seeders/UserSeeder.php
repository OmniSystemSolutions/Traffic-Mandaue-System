<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin user
        User::create([
            'name' => 'System Admin',
            'email' => 'admin@gmail.com',
            'username' => 'admin',
            'password' => Hash::make('123123'),
            'role' => 'admin',
            'ticket_start' => 0,
            'ticket_end' => 0,
        ]);

        // Employee / Traffic Enforcer
        User::create([
            'name' => 'Kyle Sanchez',
            'email' => 'enforcer1@gmail.com',
            'username' => 'enforcer1',
            'password' => Hash::make('123123'),
            'role' => 'employee',
            'ticket_start' => 101,
            'ticket_end' => 200,
        ]);

        // Employee 2 / Traffic Enforcer
        User::create([
            'name' => 'John Cena',
            'email' => 'enforcer2@gmail.com',
            'username' => 'enforcer2',
            'password' => Hash::make('123123'),
            'role' => 'employee',
            'ticket_start' => 1001,
            'ticket_end' => 2000,
        ]);
    }
}
