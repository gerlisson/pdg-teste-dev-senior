<?php

namespace Tests\Unit;

use App\Services\CalibrationRegistry;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class CalibrationRegistryCacheTest extends TestCase
{
   public function test_store_method_updates_cache_on_every_call(): void
    {        
        $service = app(CalibrationRegistry::class);

        $payload = [
            'marine_lab_id' => 1,
            'instrument' => 'ctd-01',
            'drift_ppm' => 3.2,
            'validated_at' => now()->toIso8601String(),
            'payload' => [
                'operator' => 'JP-32',
                'notes' => 'Recalibração após tempestade'
            ]
        ];

        // Primeira gravação
        $service->store($payload);

        // Segunda gravação (com novo drift)
        $payload['drift_ppm'] = 5.5;
        $service->store($payload);

        $key = 'marine-lab:1:instrument:CTD-01:calibration';
        $cached = Cache::get($key);

        $this->assertEquals(5.5, $cached['drift_ppm']);
        $this->assertEquals('CTD-01', $cached['instrument']);
    }
}
