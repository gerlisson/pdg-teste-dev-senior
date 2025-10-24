<?php

namespace App\Services\Alerts\Adapters;

use App\Models\AlertChannel;
use App\Models\AlertEvent;

interface AlertAdapterInterface
{
    public function handle(AlertChannel $channel, AlertEvent $event): array;
}
