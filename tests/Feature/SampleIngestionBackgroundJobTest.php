<?php

namespace Tests\Feature;

use App\Jobs\ProcessSampleIngestionJob;
use Illuminate\Support\Facades\Bus;
use Tests\TestCase;

class SampleIngestionBackgroundJobTest extends TestCase
{
    public function test_heavy_task_is_processed_in_background(): void
    {
        Bus::fake(); // intercepta jobs e não executa imediatamente

        $payload = [
            'lab_alias' => 'pelagic-lab',
            'batches' => 1,
            'iterations' => 5000,
        ];

        $response = $this->postJson('/api/marine-labs/ingest-samples', $payload);
        $response->assertStatus(202);

        // Verifica que o job foi enfileirado, não executado no request
        Bus::assertDispatched(ProcessSampleIngestionJob::class, function ($job) use ($payload) {
            return $job instanceof ProcessSampleIngestionJob
                && $job->payload['lab_alias'] === $payload['lab_alias'];
        });
    }
}
