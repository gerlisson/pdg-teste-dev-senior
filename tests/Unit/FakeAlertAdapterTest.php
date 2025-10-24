<?php

namespace Tests\Unit;

use App\Models\{MarineLab, AlertChannel, AlertEvent};
use App\Services\AlertDispatchService;
use App\Services\Alerts\Adapters\AlertAdapterInterface;
use Tests\TestCase;

class FakeAlertAdapterTest extends TestCase
{
    public function test_custom_fake_adapter_can_be_injected(): void
    {
        $fake = new class implements AlertAdapterInterface {
            public function handle($channel, $event): array
            {
                return ['channel' => 'fake', 'status' => 'ok', 'transport' => 'null'];
            }
        };

        $lab = MarineLab::factory()->create();
        AlertChannel::factory()->create(['marine_lab_id' => $lab->id, 'channel' => 'fake']);
        $event = AlertEvent::factory()->create(['marine_lab_id' => $lab->id]);

        $service = new AlertDispatchService(['fake' => $fake]);
        $result = $service->dispatch($lab, $event)->first();

        $this->assertEquals('ok', $result['status']);
        $this->assertEquals('fake', $result['channel']);
    }
}
