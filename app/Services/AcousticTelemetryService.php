<?php

namespace App\Services;

use App\Models\AcousticTelemetryReading;
use App\Models\MarineLab;
use App\Services\Telemetry\Concerns\NormalizesTelemetry;
use Illuminate\Support\Arr;

class AcousticTelemetryService
{
    use NormalizesTelemetry;

    public function ingest(MarineLab $lab, array $payload): AcousticTelemetryReading
    {
        // beacon_id pode vir como 'beacon_id' OU 'beacon'
        $beaconId       = (string) $this->coalesce($payload, ['beacon_id', 'beacon'], '');
        $signalStrength = $this->normalizeFloat($this->coalesce($payload, ['signal_strength'], -121.7), 2);
        
        // acústico usa ceil no battery_percent
        $batteryPercent = $this->normalizeBatteryPercent($this->coalesce($payload, ['battery_percent'], 0), 'ceil');
        $capturedAt     = $this->normalizeTimestamp($this->coalesce($payload, ['captured_at'], null), now());

        return AcousticTelemetryReading::create([
            'marine_lab_id'   => $lab->id,
            'beacon_id'       => $beaconId,
            'signal_strength' => $signalStrength,
            'battery_percent' => $batteryPercent,
            'captured_at'     => $capturedAt,
        ]);
    }
}
