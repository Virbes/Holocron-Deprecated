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
        User::create([
            'username' => 'Juve',
            'firstname' => 'Juve',
            'lastname' => 'Virbes',
            'email' => 'juvevirbes@outlook.com',
            'password' => Hash::make('#R1FelicityJones'),
            'gender' => 'male',
        ]);
 
        User::create([
            'username' => 'Virbes',
            'firstname' => 'Francisco',
            'lastname' => 'Virbes',
            'email' => 'virbes@virsato.com',
            'password' => Hash::make('nopoliceplease'),
            'gender' => 'male',

            'email_verified_at' => now(),
        ]);
    }
}
