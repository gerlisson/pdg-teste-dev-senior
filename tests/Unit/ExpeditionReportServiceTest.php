<?php

namespace Tests\Unit;

use App\Models\ExpeditionReport;
use App\Models\ExpeditionObservation;
use App\Services\ExpeditionReportService;
use Tests\TestCase;

class ExpeditionReportServiceTest extends TestCase
{    
    public function test_summarizes_expeditions_with_observation_data_correctly(): void
    {
        $region = 'Tristan Ridge ' . rand();

        $report = ExpeditionReport::factory()->create([
            'region' => $region,
            'anomaly_score' => 75,
        ]);

        ExpeditionObservation::factory()->create([
            'expedition_report_id' => $report->id,
            'instrument' => 'Sensor-X',
            'sample_count' => 200,
        ]);

        $service = app(ExpeditionReportService::class);
        $result = $service->summary($region);

        // Verifica que apenas um resumo foi retornado
        $this->assertCount(1, $result, 'Deveria haver exatamente um resumo de expedição.');

        $summary = $result->first();

        // Valida os dados do resumo
        $this->assertEquals($report->expedition_code, $summary['expedition_code']);
        $this->assertEquals($region, $summary['region']);
        $this->assertEquals(75, $summary['anomaly_score']);
        $this->assertEquals('Sensor-X', $summary['first_instrument']);
        $this->assertEquals(200, $summary['observation_samples']);
    }
}
