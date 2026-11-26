<?php

namespace Database\Factories\Housekeeping\Incident;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Housekeeping\Incident\HSKIncidentReport>
 */
class HSKIncidentReportFactory extends Factory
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

            'housekeeper_id' => fake()->numberBetween(1, 10),
            'manager_id' => fake()->numberBetween(1, 10),
            'hsk_md_area_id' => fake()->numberBetween(1, 10),
            'hsk_md_area_location_id' => fake()->numberBetween(1, 10),
            'datetime' => time(),
            'incident' => fake()->text(100),
            'caused' => fake()->text(100),
            'source_of_problem' => fake()->text(100),
            'follow_up' => fake()->text(100),
            'remark' => fake()->text(100),
            'is_approve' => fake()->boolean(),
            'approved_at' => time(),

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
