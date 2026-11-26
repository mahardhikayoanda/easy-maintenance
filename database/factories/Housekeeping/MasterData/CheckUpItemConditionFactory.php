<?php

namespace Database\Factories\Housekeeping\MasterData;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Housekeeping\MasterData\CheckUpItemCondition>
 */
class CheckUpItemConditionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'check_up_item_id' => fake()->numberBetween(1, 10),
            'condition' => fake()->word(),
        ];
    }
}
