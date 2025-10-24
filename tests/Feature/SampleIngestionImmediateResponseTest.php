<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Queue;
use Tests\TestCase;
use App\Jobs\ProcessSampleIngestionJob;

class SampleIngestionImmediateResponseTest extends TestCase
{
    public function test_ingestion_endpoint_returns_accepted_immediately(): void
    {
        Queue::fake();

        $payload = [
            'lab_alias' => 'pelagic-lab',
            'batches' => 2,
            'iterations' => 1000,
            'particle_count' => 100,
        ];

        $start = microtime(true);

        $response = $this->postJson('/api/marine-labs/ingest-samples', $payload);

        $elapsed = microtime(true) - $start;

        $response->assertStatus(202)
            ->assertJson(['status' => 'accepted'])
            ->assertJsonStructure(['message', 'job_dispatched_at']);

        // garante que o tempo de resposta foi curto (subsegundo)
        $this->assertLessThan(1.0, $elapsed, "A resposta demorou mais que o esperado.");

        // garante que o job foi despachado
        Queue::assertPushed(ProcessSampleIngestionJob::class);
    }
}
