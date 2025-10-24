<?php

namespace App\Services;

use App\Models\MarineLab;
use App\Models\OpticalTelemetryReading;
use App\Services\Telemetry\Concerns\NormalizesTelemetry;
use Illuminate\Support\Arr;

class OpticalTelemetryService
{
    use NormalizesTelemetry;

    public function ingest(MarineLab $lab, array $payload): OpticalTelemetryReading
    {
        // camera_id pode vir como 'camera_id' OU 'camera_alias'
        $cameraId      = (string) $this->coalesce($payload, ['camera_id', 'camera_alias'], '');
        $clarityIndex  = $this->normalizeFloat($this->coalesce($payload, ['clarity_index'], 0), 3);

        // óptico usa floor em 'battery' (ou 'battery_percent' se vier)
        $batteryRaw    = $this->coalesce($payload, ['battery', 'battery_percent'], 0);
        $batteryPercent= $this->normalizeBatteryPercent($batteryRaw, 'floor');
        
        // default de captured_at para óptico é "agora - 3 minutos" se não vier
        $defaultTime   = now()->subMinutes(3);
        $capturedAt    = $this->normalizeTimestamp($this->coalesce($payload, ['captured_at'], null), $defaultTime);

        return OpticalTelemetryReading::create([
            'marine_lab_id'   => $lab->id,
            'camera_id'       => $cameraId,
            'clarity_index'   => $clarityIndex,
            'battery_percent' => $batteryPercent,
            'captured_at'     => $capturedAt,
        ]);
    }
}
