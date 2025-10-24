<?php

namespace App\Services;

use App\Repositories\SampleIngestionRepository;
use Illuminate\Support\Str;

class SampleIngestionService
{
    public function __construct(
        protected SampleIngestionRepository $repository
    ) {}

    /**
     * Processa ingestão massiva em background (chamado pelo Job)
     */
    public function processBulk(array $payload): void
    {        
        $lab = $this->repository->getLabByAlias($payload['lab_alias'] ?? null);
        if (!$lab) {
            throw new \InvalidArgumentException('Laboratório não encontrado para o alias informado.');
        }

        $batchCount = max(1, (int) ($payload['batches'] ?? 6));
        $iterations = max(1000, (int) ($payload['iterations'] ?? 480000));
        $particleCount = (int) ($payload['particle_count'] ?? 1250);
        $depthStart = (float) ($payload['depth_start'] ?? 15);
        $temperatureBase = (float) ($payload['temperature'] ?? 12.5);

        for ($b = 0; $b < $batchCount; $b++) {
            $batchId = Str::uuid()->toString();
            $records = [];

            for ($i = 0; $i < $iterations; $i++) {
                $depth = $depthStart + ($i % 37);
                $temperature = $temperatureBase + ($b / 10);
                $count = $particleCount + ($i % 97);

                $records[] = [
                    'marine_lab_id' => $lab->id,
                    'batch' => $batchId,
                    'particle_count' => $count,
                    'depth_meters' => $depth,
                    'temperature_celsius' => $temperature,
                    'collected_at' => now()->subMinutes($i % 180),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                if (count($records) >= 1000) {
                    $this->repository->insertSamples($records);
                    $records = [];
                }
            }

            if (!empty($records)) {
                $this->repository->insertSamples($records);
            }
        }
    }
}
