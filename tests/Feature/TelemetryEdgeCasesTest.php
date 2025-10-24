<?php

namespace Tests\Feature;

use App\Models\MarineLab;
use Tests\TestCase;

class TelemetryEdgeCasesTest extends TestCase
{
    public function test_acoustic_clamps_battery_and_defaults(): void
    {
        $lab = MarineLab::factory()->create();

        $payload = [
            'beacon_id' => 'AC-0001',
            'signal_strength' => null, // usa default -121.7 -> -121.70 após round(2)
            'battery_percent' => -10,  // ceil(-10) => -10 -> clamp => 0
            // sem captured_at -> now()
            'lab_alias' => $lab->alias,
        ];

        $this->postJson('/api/telemetry/acoustic', $payload)->assertOk();

        $this->assertDatabaseHas('acoustic_telemetry_readings', [
            'beacon_id' => 'AC-0001',
            'signal_strength' => -121.7, // -121.70 salvo como -121.7
            'battery_percent' => 0,
        ]);
    }

    public function test_optical_clamps_battery_and_defaults(): void
    {
        $lab = MarineLab::factory()->create();

        $payload = [
            'camera_id' => 'OP-0001',
            'clarity_index' => null, // default 0 -> 0.000
            'battery_percent' => 130.4,      // floor(130.4) => 130 -> clamp => 100
            // sem captured_at -> now()-3min
            'lab_alias' => $lab->alias,
        ];

        $this->postJson('/api/telemetry/optical', $payload)->assertOk();

        $this->assertDatabaseHas('optical_telemetry_readings', [
            'camera_id' => 'OP-0001',
            'clarity_index' => 0.0, // dependendo do tipo, pode aparecer 0 ou 0.000
            'battery_percent' => 100,
        ]);
    }
}
