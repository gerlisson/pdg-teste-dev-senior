<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class CalibrationUpdateFeatureTest extends TestCase
{
    public function test_calibration_endpoint_updates_cache_with_new_data(): void
    {
        Cache::flush();

        $payload = [
            'marine_lab_id' => 1,
            'instrument' => 'lisst-deep',
            'drift_ppm' => 4.9,
            'validated_at' => now()->toIso8601String(),
            'payload' => ['operator' => 'JP-32']
        ];

        // Primeira calibração
        $response1 = $this->postJson('/api/calibrations', $payload);
        $response1->assertOk();
        $response1->assertJsonFragment(['drift_ppm' => 4.9]);

        // Segunda calibração (atualiza drift)
        $payload['drift_ppm'] = 6.2;
        $payload['payload']['operator'] = 'MC-14';

        $response2 = $this->postJson('/api/calibrations', $payload);
        $response2->assertOk()
            ->assertJsonFragment(['drift_ppm' => 6.2]);

        // Garante que o cache foi atualizado
        $key = 'marine-lab:1:instrument:LISST-DEEP:calibration';
        $cached = Cache::get($key);

        $this->assertNotNull($cached);
        $this->assertEquals(6.2, $cached['drift_ppm']);
        $this->assertEquals('MC-14', $cached['payload']['payload']['operator']);
    }
}
