<?php

namespace App\Services;

use App\Models\ExpeditionReport;
use Illuminate\Support\Collection;

class ExpeditionReportService
{
    /**
     * Retorna um resumo otimizado das expedições por região.
     * Utiliza eager loading para evitar N+1 queries.
     */
    public function summary(string $region): Collection
    {
        return ExpeditionReport::query()
            ->with(['observations' => function ($query) {
                $query->select('id', 'expedition_report_id', 'instrument', 'sample_count');
            }])
            ->where('region', $region)
            ->orderByDesc('anomaly_score')
            ->limit(25)
            ->get()
            ->map(function (ExpeditionReport $report) {
                $observationSamples = $report->observations->sum('sample_count');

                return [
                    'expedition_code' => $report->expedition_code,
                    'region' => $report->region,
                    'anomaly_score' => $report->anomaly_score,
                    'first_instrument' => optional($report->observations->first())->instrument,
                    'observation_samples' => $observationSamples,
                    'metadata' => $report->metadata,
                ];
            });
    }
}
