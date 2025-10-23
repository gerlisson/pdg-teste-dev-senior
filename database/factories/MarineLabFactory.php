<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MarineLab>
 */
class MarineLabFactory extends Factory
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
            'name' => $name,
            'alias' => Str::slug($name),
            'ocean_basin' => $this->faker->name(),
            'metadata' => [
                "contact" => $this->faker->unique()->safeEmail(),
                "coordinator_id" => $this->faker->randomDigit()
            ],
        ];
    }
}
