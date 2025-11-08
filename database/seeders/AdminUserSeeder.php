<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@omarovy.ru',
            'password' => Hash::make('admin123'), // Измените пароль после первого входа
            'email_verified_at' => now(),
        ]);
    }
}