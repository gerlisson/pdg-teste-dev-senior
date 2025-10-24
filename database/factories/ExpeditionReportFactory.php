<?php

namespace Database\Factories;

use App\Models\ExpeditionReport;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ExpeditionReport>
 */
class ExpeditionReportFactory extends Factory
{
    protected $model = ExpeditionReport::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'marine_lab_id' => 1,
            'expedition_code' => strtoupper(Str::random(8)),
            'region' => $this->faker->randomElement(['Tristan Ridge', 'Coral Bay', 'South Pacific']),
            'anomaly_score' => $this->faker->randomFloat(2, 0, 10),
            'metadata' => ['note' => $this->faker->sentence()],
        ];
    }
}
