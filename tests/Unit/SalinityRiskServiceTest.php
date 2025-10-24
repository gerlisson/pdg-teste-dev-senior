<?php

namespace Tests\Unit;

use App\Contracts\OceanDriftRepositoryInterface;
use App\Models\MarineLab;
use App\Services\SalinityRiskService;
use Mockery;
use Tests\TestCase;

class SalinityRiskServiceTest extends TestCase
{
    public function test_calculates_risk_using_repository_data(): void
    {
        $mockRepo = Mockery::mock(OceanDriftRepositoryInterface::class);

        $mockRepo->shouldReceive('salinityEnvelope')
            ->once()
            ->andReturn(collect([1.2]));

        $mockRepo->shouldReceive('driftProjection')
            ->once()
            ->andReturn(2.8);
            
        $service = new SalinityRiskService($mockRepo);

        $lab = new MarineLab(['alias' => 'atlantic-lab']);

        $result = $service->assess($lab, ['lat' => -23.5, 'lng' => -45.7]);

        $this->assertEquals('atlantic-lab', $result['lab']);
        $this->assertArrayHasKey('status', $result);
        $this->assertTrue(in_array($result['status'], ['nominal', 'critical']));
    }
}
