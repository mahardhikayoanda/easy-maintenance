<?php

namespace Database\Factories\Security\Site;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Security\Site\SiteSecurity>
 */
class SiteSecurityFactory extends Factory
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
            'security_id' => fake()->numberBetween(1, 10),
            'is_receive_whatsapp_notifications' => 1,
        ];
    }
}
