<?php

namespace App\Services\Alerts\Adapters;

use App\Models\AlertChannel;
use App\Models\AlertEvent;

class SatelliteAdapter implements AlertAdapterInterface
{
    public function handle(AlertChannel $channel, AlertEvent $event): array
    {
        $payload = [
            'uplink' => $channel->endpoint,
            'frames' => [
                base64_encode(json_encode($event->payload)),
                base64_encode($event->triggered_at->toIso8601String()),
            ],
            'checksum' => substr(md5($channel->endpoint . $event->event_type), 0, 8),
        ];

        return [
            'channel' => 'satellite',
            'status' => 'transmitted',
            'transport' => 'inmarsat',
            'payload' => $payload,
        ];
    }
}
