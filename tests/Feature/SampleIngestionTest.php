<?php

namespace Tests\Feature;

use App\Jobs\ProcessSampleIngestionJob;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class SampleIngestionTest extends TestCase
{
    public function test_sample_ingestion_dispatches_a_job()
    {
        Queue::fake();

        $payload = [
            'lab_alias' => 'pelagic-lab',
            'batches' => 2,
            'iterations' => 1000,
            'particle_count' => 100,
        ];

        $response = $this->postJson('/api/marine-labs/ingest-samples', $payload);

        $response->assertStatus(202)
             ->assertJson(['status' => 'accepted']);

        Queue::assertPushed(ProcessSampleIngestionJob::class, function(){
            return true;
        });
    }
}
