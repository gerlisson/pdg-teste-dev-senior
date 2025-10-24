<?php

namespace App\Services;

use App\Models\InstrumentCalibration;
use Illuminate\Contracts\Cache\Repository as CacheRepository;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class CalibrationRegistry
{
    public function __construct(private CacheRepository $cache) {}

    public function store(array $payload): InstrumentCalibration
    {
        $instrument = Str::of($payload['instrument'])->upper();
        $key = sprintf('marine-lab:%s:instrument:%s:calibration', $payload['marine_lab_id'], $instrument);
        
        $data = [
            'instrument' => (string) $instrument,
            'drift_ppm' => (float) $payload['drift_ppm'],
            'validated_at' => $payload['validated_at'],
            'payload' => Arr::except($payload, ['drift_ppm', 'validated_at']),
        ];
        
        $this->cache->put($key, $data);

        return InstrumentCalibration::create([
            'marine_lab_id' => $payload['marine_lab_id'],
            'instrument' => $data['instrument'],
            'drift_ppm' => $data['drift_ppm'],
            'validated_at' => $data['validated_at'],
            'payload' => $data['payload'],
        ]);
    }
}