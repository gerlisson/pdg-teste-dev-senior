<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Support\Facades\DB;

class ExpeditionSummaryTest extends TestCase
{
    private $region = 'Tristan Ridge';

    public function test_returns_valid_expedition_summary_payload_structure(): void
    {
        $region = 'Tristan Ridge';

        $response = $this->getJson('/api/expeditions/summary?region='.$this->region);

        $response->assertOk()
            ->assertJsonStructure([
                '*' => [
                    'expedition_code',
                    'region',
                    'anomaly_score',
                    'first_instrument',
                    'observation_samples',
                    'metadata'
                ]
            ]);

        $responseData = $response->json()[0];

        $this->assertArrayHasKey('expedition_code', $responseData);
        $this->assertArrayHasKey('region', $responseData);
        $this->assertArrayHasKey('anomaly_score', $responseData);
        $this->assertArrayHasKey('first_instrument', $responseData);
        $this->assertArrayHasKey('observation_samples', $responseData);
        $this->assertArrayHasKey('metadata', $responseData);

        $this->assertEquals('Tristan Ridge', $responseData['region']);
    }

    public function test_avoids_n1_queries_when_fetching_expedition_summaries(): void
    {
        DB::enableQueryLog();

        $this->getJson('/api/expeditions/summary?region='.$this->region)->assertOk();

        $queryCount = count(DB::getQueryLog());

        // Espera-se no máximo 4 queries principais: reports + observations
        $this->assertLessThanOrEqual(
            4,
            $queryCount,
            "Esperava até 4 queries principais, mas foram executadas {$queryCount}."
        );
    }
}
