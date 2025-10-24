<?php

namespace Tests\Feature;

use App\Models\MarineLab;
use Tests\TestCase;

class OpticalTelemetryIngestionTest extends TestCase
{
    public function test_optical_ingestion_normalizes_and_persists(): void
    {
        $lab = MarineLab::factory()->create();

        $payload = [
            // usando 'camera_alias' (fallback para camera_id)
            'camera_id' => 'OP-8821',
            'clarity_index' => 2.718281828, // -> 2.718
            'battery_percent' => 47.9,              // floor => 47
            // omitido 'captured_at' => deve cair no default (now - 3 min)
            'lab_alias' => $lab->alias,
        ];

        $this->postJson('/api/telemetry/optical', $payload)
            ->assertOk()
            ->assertJsonStructure(['id', 'camera_id', 'clarity_index', 'battery_percent', 'captured_at']);

        $this->assertDatabaseHas('optical_telemetry_readings', [
            'marine_lab_id' => $lab->id,
            'camera_id' => 'OP-8821',
            'clarity_index' => 2.718,
            'battery_percent' => 47,
        ]);
    }
}
