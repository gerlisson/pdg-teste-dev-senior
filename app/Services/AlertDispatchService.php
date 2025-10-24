<?php

namespace App\Services;

use App\Models\AlertChannel;
use App\Models\AlertEvent;
use App\Models\MarineLab;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class AlertDispatchService
{
    /**
     * @param array<string, AlertAdapterInterface> $adapters
     */
    public function __construct(private array $adapters = []) {}

    public function dispatch(MarineLab $lab, AlertEvent $event): Collection
    {
        return $lab->alertChannels->map(fn (AlertChannel $channel) => $this->handle($channel, $event));
    }

    private function handle(AlertChannel $channel, AlertEvent $event): array
    {
        $key = Str::lower($channel->channel);

        if (!isset($this->adapters[$key])) {
            Log::warning("No adapter found for channel [{$key}]");

            return [
                'channel' => $channel->channel,
                'status' => 'discarded',
                'transport' => 'none',
                'payload' => [
                    'endpoint' => $channel->endpoint,
                    'event' => $event->event_type,
                ],
            ];
        }

        $adapter = $this->adapters[$key];
        $result = $adapter->handle($channel, $event);

        Log::info('Alert handled by adapter', [
            'adapter' => get_class($adapter),
            'channel' => $key,
        ]);

        return $result;
    }
}
