<?php

namespace App\Services\Alerts\Adapters;

use App\Models\AlertChannel;
use App\Models\AlertEvent;
use Illuminate\Support\Str;

class EmailAdapter implements AlertAdapterInterface
{
    public function handle(AlertChannel $channel, AlertEvent $event): array
    {
        $payload = [
            'to' => $channel->endpoint,
            'subject' => sprintf('Marine Alert • %s', Str::upper($event->event_type)),
            'body' => json_encode($event->payload),
            'headers' => [
                'x-lab' => $channel->marine_lab_id,
                'x-priority' => 'critical',
            ],
        ];

        return [
            'channel' => 'email',
            'status' => 'queued',
            'transport' => 'smtp',
            'payload' => $payload,
        ];
    }
}
