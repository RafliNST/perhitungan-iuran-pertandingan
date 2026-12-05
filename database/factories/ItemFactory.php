<?php

namespace Database\Factories;

use App\Enum\ItemDistributionType;
use App\Models\Event;
use App\Models\Item;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Item>
 */
class ItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'event_id' => Event::inRandomOrder()->first()?->id ?? Event::factory(),
            'name' => $this->faker->word(),
            'price' => $this->faker->numberBetween(10000, 100000),
            'distribution_type' => $this->faker->randomElement(ItemDistributionType::cases()),
        ];
    }
}
