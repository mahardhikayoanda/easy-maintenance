<?php

namespace Database\Factories\Security\Attendance;

use App\Enums\Attendance\AttendanceType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Security\Attendance\Attendance>
 */
class AttendanceFactory extends Factory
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

            'security_id' => fake()->numberBetween(1, 10),
            'photo_id' => fake()->numberBetween(1, 10),
            'latitude' => fake()->latitude(),
            'longitude' => fake()->longitude(),
            'type' => collect(AttendanceType::cases())->random(),
            'remark' => fake()->text(),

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
