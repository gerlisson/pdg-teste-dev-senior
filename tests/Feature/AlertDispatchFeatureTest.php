<?php

namespace Tests\Feature;

use App\Models\{MarineLab, AlertChannel, AlertEvent};
use Tests\TestCase;

class AlertDispatchFeatureTest extends TestCase
{
    public function test_dispatch_uses_registered_adapters(): void
    {
        $lab = MarineLab::factory()->create();
        AlertChannel::factory()->create(['marine_lab_id' => $lab->id, 'channel' => 'email']);
        AlertEvent::factory()->create(['marine_lab_id' => $lab->id]);

        $response = $this->postJson('/api/alerts/dispatch', [
            'lab_alias' => $lab->alias,
            'event_type' => 'SATELLITE_DRIFT',
            'payload' => ['summary' => 'Test event'],
            'triggered_at' => now()->toIso8601String(),
        ]);

        $response->assertOk()
                 ->assertJsonFragment(['channel' => 'email'])
                 ->assertJsonFragment(['status' => 'queued']);
    }
}
