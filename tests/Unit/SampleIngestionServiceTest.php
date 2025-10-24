<?php

namespace Tests\Unit;

use App\Repositories\SampleIngestionRepository;
use App\Services\SampleIngestionService;
use App\Models\MarineLab;
use Mockery;
use Tests\TestCase;

class SampleIngestionServiceTest extends TestCase
{
    public function test_process_bulk_calls_repository_correctly(): void
    {
        // cria mock do repository
        $repository = Mockery::mock(SampleIngestionRepository::class);
        $service = new SampleIngestionService($repository);

        $lab = MarineLab::factory()->create();
        $alias = $lab->alias;

        // simula retorno do laboratório
        $repository->shouldReceive('getLabByAlias')
            ->once()
            ->with($alias)
            ->andReturn($lab);

        // deve receber várias chamadas a insertSamples()
        $repository->shouldReceive('insertSamples')
            ->atLeast()->once()
            ->andReturnTrue();

        $payload = [
            'lab_alias' => $alias,
            'batches' => 1,
            'iterations' => 1500,
            'particle_count' => 50,
        ];

        $service->processBulk($payload);

        // se chegou até aqui sem exceção -> passou
        $this->assertTrue(true);
    }

    public function test_throws_exception_when_lab_not_found(): void
    {
        $repository = Mockery::mock(SampleIngestionRepository::class);
        $repository->shouldReceive('getLabByAlias')->andReturn(null);

        $service = new SampleIngestionService($repository);

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Laboratório não encontrado para o alias informado.');

        $service->processBulk(['lab_alias' => 'unknown-lab']);
    }
}
