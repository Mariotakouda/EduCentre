<?php

namespace Database\Seeders;

use App\Models\User;
use App\RoleEnum;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Création de l'administrateur (Superviseur)
        User::create([
            'firstname' => 'Admin',
            'lastname'  => 'System',
            'email'     => 'admin@school.com',
            'password'  => Hash::make('password'),
            'phone'     => '70707070',
            'role'      => RoleEnum::Admin,
            'photo'     => 'admin.png',
        ]);
    }
}
