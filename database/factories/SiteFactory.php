<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Site>
 */
class SiteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'uuid' => fake()->uuid(),

            'site_category_id' => fake()->numberBetween(1, 10),
            'photo_id' => fake()->numberBetween(1, 10),
            'name' => fake()->company(),
            'code' => fake()->word(),
            'address' => fake()->address(),
            'is_report_nullable' => 1,
            'is_auto_approve' => 1,
            'description' => fake()->sentence(),

            'is_active' => 1,
            'version' => 0,
            'created_by' => null,
            'updated_by' => null,
            'deleted_by' => null,
            'created_at' => time(),
            'updated_at' => time(),
            'deleted_at' => null,
        ];
    }
}
