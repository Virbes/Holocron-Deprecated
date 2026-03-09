<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use App\Models\User;
use App\Domains\Events\Models\Event;
use App\Domains\Events\Models\EventType;
use App\Domains\Events\Models\EventResult;
use App\Domains\Events\Models\EventDistance;
use App\Domains\Events\Models\EventParticipant;

use App\Domains\Events\Enums\EventStatus;
use App\Domains\Events\Enums\EventCompletionStatus;
use App\Domains\Events\Enums\EventRegistrationStatus;

class AddRaceDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Creating 100 users...');
        $users = User::factory(100)->create();
        $this->command->info('Users created successfully.');

        // Create 5 upcoming events (not started yet)
        $this->command->info('Creating 5 upcoming events...');
        $upcomingEvents = Event::factory(5)->upcoming()->create();
        $this->addParticipantsToEvents($upcomingEvents, $users, 50, false); // No results for upcoming events
        $this->command->info('Upcoming events created successfully.');

        // Create 5 events in progress
        // $this->command->info('Creating 5 events in progress...');
        // $inProgressEvents = Event::factory(5)->inProgress()->create();
        // $this->addParticipantsToEvents($inProgressEvents, $users, 50, false); // No results yet for in-progress events
        // $this->command->info('Events in progress created successfully.');

        // Create 5 completed events
        $this->command->info('Creating 5 completed events with results...');
        $completedEvents = Event::factory(5)->completed()->create();
        $this->addParticipantsToEvents($completedEvents, $users, 50, true); // Add results for completed events
        $this->command->info('Completed events created successfully.');

        $this->command->info('Race data seeding completed successfully!');
    }

    /**
     * Add participants to events and optionally create results
     */
    private function addParticipantsToEvents($events, $users, $participantCount, $createResults = false): void
    {
        foreach ($events as $event) {
            // Get random users for this event
            $eventUsers = $users->random(min($participantCount, $users->count()));
            
            // Get event categories
            $distances = $event->eventDistances;
            
            if ($distances->isEmpty()) {
                $this->command->warn("Event {$event->name} has no categories, skipping participants.");
                continue;
            }

            $participants = collect();
            
            foreach ($eventUsers as $user) {
                // Assign random distance
                $distance = $distances->random();
                
                $participant = EventParticipant::create([
                    'user_id' => $user->id,
                    'event_id' => $event->id,
                    'distance_id' => $distance->id,
                    'registration_date' => $event->start_date->subDays(fake()->numberBetween(1, 30)),
                    'registration_status' => EventRegistrationStatus::CONFIRMED,
                    'payment_required' => fake()->boolean(70),
                    'extra_data' => [
                        'emergency_contact' => fake()->name(),
                        'emergency_phone' => fake()->phoneNumber(),
                        'medical_conditions' => fake()->optional()->sentence(),
                        'dietary_restrictions' => fake()->optional()->sentence(),
                    ],
                ]);
                
                $participants->push($participant);
            }

            // Create results for completed events
            if ($createResults && $participants->isNotEmpty()) {
                $this->createResultsForEvent($event, $participants, $distances);
            }
        }
    }

    /**
     * Create realistic results for an event
     */
    private function createResultsForEvent($event, $participants, $distances): void
    {
        $results = collect();
        
        foreach ($distances as $distance) {
            $distanceParticipants = $participants->where('distance_id', $distance->id);
            
            if ($distanceParticipants->isEmpty()) {
                continue;
            }
            
            // Sort participants randomly for realistic results
            $distanceParticipants = $distanceParticipants->shuffle();
            
            $position = 1;
            $overallPosition = 1;
            
            foreach ($distanceParticipants as $participant) {
                // 5% chance of DNF, 2% chance of disqualification
                $random = fake()->numberBetween(1, 100);
                
                if ($random <= 5) {
                    // Did not finish
                    EventResult::create([
                        'event_id' => $event->id,
                        'participant_id' => $participant->id,
                        'distance_id' => $distance->id,
                        'position' => null,
                        'overall_position' => null,
                        'did_not_finish' => true,
                        'disqualified' => false,
                        'is_final' => true,
                        'recorded_at' => $event->end_date,
                    ]);
                } elseif ($random <= 7) {
                    // Disqualified
                    EventResult::create([
                        'event_id' => $event->id,
                        'participant_id' => $participant->id,
                        'distance_id' => $distance->id,
                        'position' => null,
                        'overall_position' => null,
                        'did_not_finish' => false,
                        'disqualified' => true,
                        'is_final' => true,
                        'recorded_at' => $event->end_date,
                    ]);
                } else {
                    // Finished successfully
                    $_distance = $distance->distance;
                    $baseMinutesPerKm = 4.0; // Base pace for position 1
                    $paceVariation = ($position - 1) * 0.08; // Slower pace for higher positions
                    $pacePerKm = $baseMinutesPerKm + $paceVariation;
                    
                    $totalMinutes = $_distance * $pacePerKm;
                    $hours = floor($totalMinutes / 60);
                    $minutes = floor($totalMinutes % 60);
                    $seconds = floor(($totalMinutes - floor($totalMinutes)) * 60);
                    
                    $finishTime = sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);
                    
                    EventResult::create([
                        'event_id' => $event->id,
                        'participant_id' => $participant->id,
                        'distance_id' => $distance->id,
                        'finish_time' => $finishTime,
                        'net_time' => $finishTime,
                        'gun_time' => $finishTime,
                        'position' => $position,
                        'overall_position' => $overallPosition,
                        'pace_per_km' => round($pacePerKm, 2),
                        'did_not_finish' => false,
                        'disqualified' => false,
                        'is_final' => true,
                        'recorded_at' => $event->end_date,
                        'split_times' => $this->generateSplitTimes($_distance, $finishTime),
                    ]);
                    
                    $position++;
                    $overallPosition++;
                }
            }
        }
    }

    /**
     * Generate realistic split times based on distance and finish time
     */
    private function generateSplitTimes(float $distance, string $finishTime): array
    {
        $finishTimeSeconds = $this->timeToSeconds($finishTime);
        $splits = [];
        
        if ($distance >= 5.0) {
            $splits['5k'] = $this->secondsToTime($finishTimeSeconds * (5.0 / $distance));
        }
        
        if ($distance >= 10.0) {
            $splits['10k'] = $this->secondsToTime($finishTimeSeconds * (10.0 / $distance));
        }
        
        if ($distance >= 21.0) {
            $splits['21k'] = $this->secondsToTime($finishTimeSeconds * (21.0 / $distance));
        }
        
        if ($distance >= 35.0) {
            $splits['35k'] = $this->secondsToTime($finishTimeSeconds * (35.0 / $distance));
        }
        
        return $splits;
    }

    /**
     * Convert time string to seconds
     */
    private function timeToSeconds(string $time): int
    {
        $parts = explode(':', $time);
        return ($parts[0] * 3600) + ($parts[1] * 60) + $parts[2];
    }

    /**
     * Convert seconds to time string
     */
    private function secondsToTime(int $seconds): string
    {
        $hours = floor($seconds / 3600);
        $minutes = floor(($seconds % 3600) / 60);
        $secs = $seconds % 60;
        
        return sprintf('%02d:%02d:%02d', $hours, $minutes, $secs);
    }
}
