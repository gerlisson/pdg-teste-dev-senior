<?php

namespace App\Services\Alerts\Adapters;

use App\Models\AlertChannel;
use App\Models\AlertEvent;

class SmsAdapter implements AlertAdapterInterface
{
    public function handle(AlertChannel $channel, AlertEvent $event): array
    {
        $payload = [
            'number' => $channel->endpoint,
            'message' => sprintf('[%s] %s', $event->event_type, data_get($event->payload, 'summary')),
            'meta' => [
                'window' => now()->addMinutes(5)->toIso8601String(),
                'priority' => data_get($channel->constraints, 'priority', 'high'),
            ],
        ];

        return [
            'channel' => 'sms',
            'status' => 'sent',
            'transport' => 'vonage',
            'payload' => $payload,
        ];
    }
}
