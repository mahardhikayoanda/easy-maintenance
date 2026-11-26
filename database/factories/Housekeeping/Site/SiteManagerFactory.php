<?php

namespace Database\Factories\Housekeeping\Site;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Housekeeping\Site\SiteManager>
 */
class SiteManagerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'site_id' => fake()->numberBetween(1, 10),
            'manager_id' => fake()->numberBetween(1, 10),
            'is_receive_whatsapp_notifications' => 1,
        ];
    }
}
