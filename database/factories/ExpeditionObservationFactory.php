<?php

namespace Database\Factories;

use App\Models\ExpeditionObservation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ExpeditionObservation>
 */
class ExpeditionObservationFactory extends Factory
{
    protected $model = ExpeditionObservation::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'expedition_report_id' => 1,
            'instrument' => $this->faker->randomElement(['CTD', 'Sonar', 'Optical Sensor']),
            'summary' => $this->faker->randomElement(['Particle size distribution analysis.', 'Discrete sample collection at depth.', 'Water column fluorescence measurement.']),
            'sample_count' => $this->faker->numberBetween(10, 300),
        ];
    }
}
