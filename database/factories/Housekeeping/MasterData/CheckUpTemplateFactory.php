<?php

namespace Database\Factories\Housekeeping\MasterData;

use App\Enums\MasterData\CheckUpTemplateStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Housekeeping\MasterData\CheckUpTemplate>
 */
class CheckUpTemplateFactory extends Factory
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

            'site_id' => fake()->numberBetween(1, 10),
            'area_location_id' => fake()->numberBetween(1, 10),
            'area_id' => fake()->numberBetween(1, 10),
            'name' => fake()->word(),
            'code' => fake()->word(),
            'description' => fake()->sentence(),
            'status' => collect(CheckUpTemplateStatus::cases())->random(),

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
