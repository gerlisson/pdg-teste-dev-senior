<?php

namespace Tests\Feature;

use Tests\TestCase;

class SalinityRiskEndpointTest extends TestCase
{
    public function test_salinity_risk_endpoint_returns_200_and_data(): void
    {
        $payload = [
            'lab_alias' => 'pelagic-lab',
            'coordinates' => [
                ['lat' => -37.92, 'lng' =>  -11.44],
                ['lat' => -38.1, 'lng' =>  -11.6]
            ]
        ];

        $response = $this->postJson('/api/salinity/assess', $payload);

        $response->assertOk()
            ->assertJsonStructure([
                'lab',
                'status',
                'projection',
                'envelope' => []
            ]);
    }
}
