<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {

        $this->command->info('');
        $this->command->info('');

        $this->call([
            UserSeeder::class,
            RoleAndPermissionSeeder::class,

            EventTypeSeeder::class,
            EventSeeder::class,
        ]);
    }
}
