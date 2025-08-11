<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Enums\EventStatus;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Event::factory(50)->create([
            'status' => EventStatus::ACTIVE,
        ]);
    }
}
