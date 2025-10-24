<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\AlertEvent>
 */
class AlertEventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'marine_lab_id' => 1,
            'event_type' => 'SATELLITE_DRIFT',
            'payload' => [],
            'triggered_at' => $this->faker->dateTime()
        ];
    }
}
