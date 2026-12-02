<?php

namespace Database\Factories;

use App\Models\ItemExpense;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ItemExpense>
 */
class ItemExpenseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => $this->faker->randomElement(\App\Models\User::pluck('id')->toArray()),
            'item_id' => $this->faker->randomElement(\App\Models\Item::pluck('id')->toArray()),
            'event_id' => $this->faker->randomElement(\App\Models\Event::pluck('id')->toArray()),
            'qty' => $this->faker->numberBetween(1, 5),
        ];
    }
}
