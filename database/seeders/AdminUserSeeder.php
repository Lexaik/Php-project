<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Администратор',
            'email' => 'admin@homework.local',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Создаем несколько тестовых пользователей
        User::factory(10)->create(['role' => 'user']);
    }
}
