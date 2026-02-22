<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

use App\Shared\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::insert([
            [
                'username' => 'Vader',
                'firstname' => 'Juve',
                'lastname' => 'Virbes',
                'photo' => get_random_avatar(),
                'email' => 'juve@holocron.com',
                'password' => Hash::make('holocron-vader-admin'),
                'gender' => User::GENDER_MALE,
                'email_verified_at' => now(),
            ],
            [
                'username' => 'Virbes',
                'firstname' => 'Francisco',
                'lastname' => 'Virbes',
                'photo' => get_random_avatar(),
                'email' => 'francisco.virbes@holocron.com',
                'password' => Hash::make('nopoliceplease'),
                'gender' => User::GENDER_MALE,
                'email_verified_at' => now(),
            ],
            [
                // Organizer user
                'username' => 'Cassiopeia',
                'firstname' => 'Cassiopeia',
                'lastname' => 'Organizer',
                'gender' => User::GENDER_FEMALE,
                'photo' => get_random_avatar(),
                'email' => 'organizer@holocron.com',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ],
            [
                // Participant user
                'username' => 'Betelgeuse',
                'firstname' => 'Betelgeuse',
                'lastname' => 'Participant',
                'gender' => User::GENDER_FEMALE,
                'photo' => get_random_avatar(),
                'email' => 'participant@holocron.com',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ],
            [
                // User with multiple roles
                'username' => 'Leo',
                'firstname' => 'Leo',
                'lastname' => 'Role',
                'gender' => User::GENDER_MALE,
                'photo' => get_random_avatar(),
                'email' => 'multirole@holocron.com',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ],
        ]);
    }
}
