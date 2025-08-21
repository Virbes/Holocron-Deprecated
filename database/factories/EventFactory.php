<?php

namespace Database\Factories;

use App\Models\Event;
use App\Enums\EventStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

class EventFactory extends Factory
{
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
        $endDate = $this->faker->dateTimeBetween($startDate, $startDate->modify('+1 day'));

        $name = $this->faker->company;

        return [
            'event_type_id' => 1,
            'name' => $name,
            'slug' => Event::generateSlug($name),
            'image' => 'https://picsum.photos/seed/' . uniqid() . '/600/400',
            'description' => $this->faker->paragraph,
            'location' => $this->faker->city,
            'country' => $this->faker->country,
            'state' => $this->faker->state,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'max_participants' => $this->faker->numberBetween(10, 100),
            'extra_data' => null,
            'status' => $this->faker->randomElement(EventStatus::all()),
        ];
    }

    public function configure()
    {
        return $this->afterCreating(function (Event $event) {
            foreach ($this->categories as $categoryName => $category) {
                $event->eventCategories()->create([
                    'name' => $categoryName,
                    'distance' => $category['distance'],
                    'extra_data' => null
                ]);
            }
        });
    }
}
