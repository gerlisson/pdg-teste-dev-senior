<?php

namespace Tests\Feature;

use App\Models\MarineLab;
use Tests\TestCase;

class AcousticTelemetryIngestionTest extends TestCase
{
    public function test_acoustic_ingestion_normalizes_and_persists(): void
    {
        $lab = MarineLab::factory()->create();

        $payload = [
            // usando 'beacon' (fallback para beacon_id)
            'beacon_id' => 'AC-5541',
            'signal_strength' => -119.2749, // deve virar -119.27
            'battery_percent' => 47.3,      // ceil => 48
            'captured_at' => now()->toIso8601String(),
            'lab_alias' => $lab->alias,
        ];

        $this->postJson('/api/telemetry/acoustic', $payload)
            ->assertOk()
            ->assertJsonStructure(['id', 'beacon_id', 'signal_strength', 'battery_percent', 'captured_at']);

        $this->assertDatabaseHas('acoustic_telemetry_readings', [
            'marine_lab_id' => $lab->id,
            'beacon_id' => 'AC-5541',
            'signal_strength' => -119.27,
            'battery_percent' => 48,
        ]);
    }
}
