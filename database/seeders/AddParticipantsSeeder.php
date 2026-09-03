<?php

namespace Database\Seeders;

use App\Models\User;
use App\Modules\Events\Models\Event;
use Illuminate\Database\Seeder;

class AddParticipantsSeeder extends Seeder
{
    public function run(): void
    {
        $maxParticipants = 50;

        $events = Event::all();
        $users = User::all();

        foreach ($events as $event) {
            $participants = $event->participants()->count();
            $eventDistances = $event->eventDistances;
            $remainingParticipants = $maxParticipants - $participants;

            $event->participants()->attach($users->random($remainingParticipants)->map(fn ($user) => [
                'user_id' => $user->id,
                'event_id' => $event->id,
                'distance_id' => $eventDistances->random()->id,
            ]));
        }
    }
}
