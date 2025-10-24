<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\AlertChannel>
 */
class AlertChannelFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = $this->faker->name();

        return [
            'marine_lab_id' => 1,
            'channel' => 'email',
            'endpoint' => $this->faker->unique()->safeEmail(),
            'constraints' => ['batch' => false, 'priority' => 'high']
        ];
    }
}
