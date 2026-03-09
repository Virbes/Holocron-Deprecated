<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

use App\Domains\Events\Models\Event;
use App\Domains\Events\Enums\EventStatus;
use App\Domains\Events\Enums\EventModality;
use App\Domains\Events\Enums\EventCompletionStatus;

class EventFactory extends Factory
{
    protected $model = Event::class;

    protected $categories = [
        '5K' => [
            'distance' => 5,
            'extra_data' => null,
        ],
        '10K' => [
            'distance' => 10,
            'extra_data' => null,
        ],
        '21K' => [
            'distance' => 21,
            'extra_data' => null,
        ],
    ];

    public function definition(): array
    {
        $startDate = $this->faker->dateTimeBetween('now', '+1 year');
        $endDate = (clone $startDate)->modify('+1 day');

        $raceTypes = ['5K', '10K', '21K', 'Maratón', 'Ultra Trail', 'Carrera Nocturna'];
        $raceType = $this->faker->randomElement($raceTypes);
        $name = $raceType . ' ' . $this->faker->city;

        return [
            'event_type_id' => 1,
            'name' => $name,
            'slug' => Event::generateSlug($name),
            'image' => 'https://picsum.photos/seed/' . uniqid() . '/600/400',
            'description' => $this->faker->paragraph(3),
            'location' => $this->faker->city,
            'country' => 'México',
            'state' => $this->faker->state,
            'place' => $this->faker->randomElement(['Comitan', 'Margaritas', 'Las Rosas', 'Trinitaria', 'Tzimol', 'Simojovel']),
            'start_date' => $startDate,
            'end_date' => $endDate,
            'max_participants' => $this->faker->numberBetween(50, 500),
            'price' => $this->faker->randomFloat(2, 50, 500),
            'race_type' => $raceType,
            'modality' => EventModality::FISICA,
            'extra_data' => [
                'registration_deadline' => (clone $startDate)->modify('-7 days')->format('Y-m-d H:i:s'),
                'entry_fee' => $this->faker->randomFloat(2, 50, 500),
                'difficulty_level' => $this->faker->randomElement(['Beginner', 'Intermediate', 'Advanced']),
                'terrain_type' => $this->faker->randomElement(['Asfalto', 'Sendero', 'Mixto']),
            ],
            'status' => EventStatus::ACTIVE,
            'completion_status' => EventCompletionStatus::PUBLISHED,
        ];
    }

    public function upcoming()
    {
        return $this->state(function (array $attributes) {
            $startDate = $this->faker->dateTimeBetween('+1 day', '+3 months');
            $endDate = (clone $startDate)->modify('+1 day');

            return [
                'start_date' => $startDate,
                'end_date' => $endDate,
                'status' => EventStatus::ACTIVE,
                'completion_status' => EventCompletionStatus::PUBLISHED,
            ];
        });
    }

    public function inProgress()
    {
        return $this->state(function (array $attributes) {
            $startDate = $this->faker->dateTimeBetween('-2 hours', 'now');
            $endDate = (clone $startDate)->modify('+2 hours');

            return [
                'start_date' => $startDate,
                'end_date' => $endDate,
                'status' => EventStatus::ACTIVE,
                'completion_status' => EventCompletionStatus::PUBLISHED,
            ];
        });
    }

    public function completed()
    {
        return $this->state(function (array $attributes) {
            $startDate = $this->faker->dateTimeBetween('-1 month', '-2 days');
            $endDate = (clone $startDate)->modify('+1 day');

            return [
                'start_date' => $startDate,
                'end_date' => $endDate,
                'status' => EventStatus::ACTIVE,
                'completion_status' => EventCompletionStatus::PUBLISHED,
            ];
        });
    }

    public function configure()
    {
        return $this->afterCreating(function (Event $event) {
            // Create distances based on race type
            $raceType = $event->race_type;
            $distances = [];

            switch ($raceType) {
                case '5K':
                    $distances = [['name' => 'General', 'distance' => 5.0]];
                    break;
                case '10K':
                    $distances = [['name' => 'General', 'distance' => 10.0]];
                    break;
                case '21K':
                    $distances = [['name' => 'General', 'distance' => 21.1]];
                    break;
                case 'Maratón':
                    $distances = [['name' => 'General', 'distance' => 42.2]];
                    break;
                case 'Ultra Trail':
                    $distances = [
                        ['name' => '15K Trail', 'distance' => 15.0],
                        ['name' => '25K Trail', 'distance' => 25.0],
                    ];
                    break;
                default:
                    $distances = [['name' => 'General', 'distance' => 10.0]];
            }

            foreach ($distances as $category) {
                $event->eventDistances()->create([
                    'name' => $category['name'],
                    'distance' => $category['distance'],
                    'description' => "Categoría {$category['name']}",
                    'is_active' => true,
                ]);
            }
        });
    }
}
