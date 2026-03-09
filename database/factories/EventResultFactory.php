<?php

namespace Database\Factories;

use App\Domains\Events\Models\EventResult;
use App\Domains\Events\Models\EventParticipant;
use App\Domains\Events\Models\Event;
use App\Domains\Events\Models\EventDistance;
use Illuminate\Database\Eloquent\Factories\Factory;
use Carbon\Carbon;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Domains\Events\Models\EventResult>
 */
class EventResultFactory extends Factory
{
    protected $model = EventResult::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $finishTime = $this->faker->time('H:i:s');
        $netTime = $finishTime;
        $gunTime = $this->faker->time('H:i:s');
        
        return [
            'event_id' => Event::factory(),
            'participant_id' => EventParticipant::factory(),
            'category_id' => EventDistance::factory(),
            'finish_time' => $finishTime,
            'net_time' => $netTime,
            'gun_time' => $gunTime,
            'position' => $this->faker->numberBetween(1, 100),
            'overall_position' => $this->faker->numberBetween(1, 100),
            'pace_per_km' => $this->faker->randomFloat(2, 3.5, 7.0), // Pace between 3:30 and 7:00 per km
            'did_not_finish' => false,
            'disqualified' => false,
            'is_final' => true,
            'recorded_at' => $this->faker->dateTimeBetween('-1 month', 'now'),
            'split_times' => [
                '5k' => $this->faker->time('H:i:s'),
                '10k' => $this->faker->time('H:i:s'),
                '21k' => $this->faker->time('H:i:s'),
                '35k' => $this->faker->time('H:i:s'),
            ],
        ];
    }

    /**
     * Indicate that the participant did not finish.
     */
    public function didNotFinish(): static
    {
        return $this->state(fn (array $attributes) => [
            'did_not_finish' => true,
            'disqualified' => false,
            'finish_time' => null,
            'net_time' => null,
            'gun_time' => null,
            'position' => null,
            'overall_position' => null,
            'pace_per_km' => null,
        ]);
    }

    /**
     * Indicate that the participant was disqualified.
     */
    public function disqualified(): static
    {
        return $this->state(fn (array $attributes) => [
            'did_not_finish' => false,
            'disqualified' => true,
            'finish_time' => null,
            'net_time' => null,
            'gun_time' => null,
            'position' => null,
            'overall_position' => null,
            'pace_per_km' => null,
        ]);
    }

    /**
     * Generate realistic times based on distance and position.
     */
    public function withRealisticTimes(float $distance, int $position): static
    {
        return $this->state(function (array $attributes) use ($distance, $position) {
            // Base time calculation based on distance and position
            $baseMinutesPerKm = 4.0; // Base pace for position 1
            $paceVariation = ($position - 1) * 0.1; // Slower pace for higher positions
            $pacePerKm = $baseMinutesPerKm + $paceVariation;
            
            $totalMinutes = $distance * $pacePerKm;
            $hours = floor($totalMinutes / 60);
            $minutes = floor($totalMinutes % 60);
            $seconds = floor(($totalMinutes - floor($totalMinutes)) * 60);
            
            $finishTime = sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);
            
            return [
                'finish_time' => $finishTime,
                'net_time' => $finishTime,
                'gun_time' => $finishTime,
                'position' => $position,
                'overall_position' => $position,
                'pace_per_km' => round($pacePerKm, 2),
            ];
        });
    }

    /**
     * Generate results for a specific category.
     */
    public function forCategory(EventDistance $category): static
    {
        return $this->state(fn (array $attributes) => [
            'category_id' => $category->id,
        ]);
    }

    /**
     * Generate results for a specific event.
     */
    public function forEvent(Event $event): static
    {
        return $this->state(fn (array $attributes) => [
            'event_id' => $event->id,
        ]);
    }

    /**
     * Generate results for a specific participant.
     */
    public function forParticipant(EventParticipant $participant): static
    {
        return $this->state(fn (array $attributes) => [
            'participant_id' => $participant->id,
            'category_id' => $participant->category_id,
        ]);
    }
}
