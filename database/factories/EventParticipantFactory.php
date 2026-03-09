<?php

namespace Database\Factories;

use App\Models\User;
use App\Domains\Events\Models\EventParticipant;
use App\Domains\Events\Models\Event;
use App\Domains\Events\Models\EventDistance;
use App\Domains\Events\Enums\EventRegistrationStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Domains\Events\Models\EventParticipant>
 */
class EventParticipantFactory extends Factory
{
    protected $model = EventParticipant::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'event_id' => Event::factory(),
            'category_id' => EventDistance::factory(),
            'registration_date' => $this->faker->dateTimeBetween('-6 months', 'now'),
            'registration_status' => EventRegistrationStatus::CONFIRMED,
            'payment_required' => $this->faker->boolean(70), // 70% chance of payment required
            'extra_data' => [
                'emergency_contact' => $this->faker->name(),
                'emergency_phone' => $this->faker->phoneNumber(),
                'medical_conditions' => $this->faker->optional()->sentence(),
                'dietary_restrictions' => $this->faker->optional()->sentence(),
            ],
        ];
    }

    /**
     * Indicate that the participant is pending.
     */
    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'registration_status' => EventRegistrationStatus::PENDING,
        ]);
    }

    /**
     * Indicate that the participant is confirmed.
     */
    public function confirmed(): static
    {
        return $this->state(fn (array $attributes) => [
            'registration_status' => EventRegistrationStatus::CONFIRMED,
        ]);
    }

    /**
     * Indicate that the participant is cancelled.
     */
    public function cancelled(): static
    {
        return $this->state(fn (array $attributes) => [
            'registration_status' => EventRegistrationStatus::CANCELLED,
        ]);
    }

    /**
     * Indicate that payment is required.
     */
    public function paymentRequired(): static
    {
        return $this->state(fn (array $attributes) => [
            'payment_required' => true,
        ]);
    }

    /**
     * Indicate that payment is not required.
     */
    public function noPaymentRequired(): static
    {
        return $this->state(fn (array $attributes) => [
            'payment_required' => false,
        ]);
    }
}
