<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ExpeditionReportResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'expedition_code' => $this->resource['expedition_code'] ?? null,
            'region' => $this->resource['region'] ?? null,
            'anomaly_score' => $this->resource['anomaly_score'] ?? null,
            'first_instrument' => $this->resource['first_instrument'] ?? null,
            'observation_samples' => $this->resource['observation_samples'] ?? 0,
            'metadata' => $this->resource['metadata'] ?? [],
        ];
    }
}
