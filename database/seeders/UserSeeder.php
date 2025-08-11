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
        User::insert([
            [
                'username' => 'Vader',
                'firstname' => 'Juve',
                'lastname' => 'Virbes',
                'email' => 'juve@holocron.com',
                'password' => Hash::make('holocron-vader-admin'),
                'gender' => 'male',

                'email_verified_at' => now(),
            ],
            [
                'username' => 'Juve',
                'firstname' => 'Juve',
                'lastname' => 'Virbes',
                'email' => 'juvevirbes@outlook.com',
                'password' => Hash::make('#R1FelicityJones'),
                'gender' => 'male',

                'email_verified_at' => now(),
            ],
            [
                'username' => 'Virbes',
                'firstname' => 'Francisco',
                'lastname' => 'Virbes',
                'email' => 'forces-mortal-modz@hotmail.com',
                'password' => Hash::make('nopoliceplease'),
                'gender' => 'male',

                'email_verified_at' => now(),
            ]
        ]);
    }
}
