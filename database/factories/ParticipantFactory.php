<?php

namespace Database\Factories;

use App\Enum\PaymentStatus;
use App\Models\Event;
use App\Models\Participant;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Participant>
 */
class ParticipantFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $event = Event::inRandomOrder()->first();
        $participant = User::inRandomOrder()->first();

        return [
            'event_id' => $event->id,
            'user_id' => $participant->id,
            'attended_at' => now()->subDays(random_int(0, 30)),
            'is_paid' => random_int(0, 1) === 1,
            'fee_total' => fake()->numberBetween(15000, 55000)
        ];
    }
}
