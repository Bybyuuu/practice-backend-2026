<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Resource;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'client2@test.com'],
            [
                'name' => 'Client User',
                'password' => Hash::make('123456'),
                'role' => 'client',
            ]
        );

        User::updateOrCreate(
            ['email' => 'manager@test.com'],
            [
                'name' => 'Manager User',
                'password' => Hash::make('123456'),
                'role' => 'manager',
            ]
        );

        User::updateOrCreate(
            ['email' => 'admin@test.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('123456'),
                'role' => 'admin',
            ]
        );

        Resource::updateOrCreate(
            ['title' => 'Индивидуальное занятие'],
            [
                'type' => 'training',
                'description' => 'Персональная тренировка',
                'capacity' => 1,
                'is_active' => true,
                'attributes' => ['duration_minutes' => 60],
            ]
        );

        Resource::updateOrCreate(
            ['title' => 'Групповое занятие'],
            [
                'type' => 'group',
                'description' => 'Занятие в группе',
                'capacity' => 5,
                'is_active' => true,
                'attributes' => ['duration_minutes' => 90],
            ]
        );
    }
}