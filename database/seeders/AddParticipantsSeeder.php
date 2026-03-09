<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use App\Models\User;
use App\Domains\Events\Models\Event;

class AddParticipantsSeeder extends Seeder
{
    public function run(): void
    {
        $maxParticipants = 50;

        $events = Event::all();
        $users = User::all();

        foreach ($events as $event) {
            $participants = $event->participants()->count();
            $eventCategories = $event->eventCategories;
            $remainingParticipants = $maxParticipants - $participants;

            $event->participants()->attach($users->random($remainingParticipants)->map(fn($user) => [
                'user_id' => $user->id,
                'event_id' => $event->id,
                'category_id' => $eventCategories->random()->id,
            ]));
        }
    }
}
