<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // First create roles and permissions
        $this->call(RoleAndPermissionSeeder::class);
        
        // Then create other data
        $this->call(EventTypeSeeder::class);
        $this->call(EventSeeder::class);
        
        // Create comprehensive race data with participants and results
        $this->call(RaceDataSeeder::class);
    }
}
