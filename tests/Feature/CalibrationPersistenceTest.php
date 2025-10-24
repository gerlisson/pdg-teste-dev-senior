<?php

namespace Tests\Integration;

use App\Models\InstrumentCalibration;
use App\Services\CalibrationRegistry;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class CalibrationPersistenceTest extends TestCase
{
    public function test_calibration_is_persisted_correctly_in_database(): void
    {
        Cache::flush();

        $service = app(CalibrationRegistry::class);

        $payload = [
            'marine_lab_id' => 1,
            'instrument' => 'optical-99',
            'drift_ppm' => 8.55,
            'validated_at' => now()->toIso8601String(),
            'payload' => ['comment' => 'Automated calibration']
        ];

        $calibration = $service->store($payload);

        $this->assertDatabaseHas('instrument_calibrations', [
            'marine_lab_id' => 1,
            'instrument' => 'OPTICAL-99',
            'drift_ppm' => 8.55,
        ]);

        $this->assertInstanceOf(InstrumentCalibration::class, $calibration);
        $this->assertEquals('OPTICAL-99', $calibration->instrument);
    }
}
