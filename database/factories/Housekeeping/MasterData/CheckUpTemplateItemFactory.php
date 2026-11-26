<?php

namespace Database\Factories\Housekeeping\MasterData;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Housekeeping\MasterData\CheckUpTemplateItem>
 */
class CheckUpTemplateItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'check_up_template_id' => fake()->numberBetween(1, 10),
            'check_up_item_id' => fake()->numberBetween(1, 10),
        ];
    }
}
