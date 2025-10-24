<?php

namespace Tests\Unit;

use App\Models\AlertChannel;
use App\Models\AlertEvent;
use App\Services\Alerts\Adapters\EmailAdapter;
use Tests\TestCase;

class EmailAdapterTest extends TestCase
{
    public function test_email_adapter_generates_expected_payload(): void
    {
        $adapter = new EmailAdapter();
        $channel = AlertChannel::factory()->make(['endpoint' => 'ops@example.com']);
        $event = AlertEvent::factory()->make(['event_type' => 'SALINITY_WARNING']);

        $result = $adapter->handle($channel, $event);

        $this->assertSame('smtp', $result['transport']);
        $this->assertArrayHasKey('subject', $result['payload']);
    }
}
