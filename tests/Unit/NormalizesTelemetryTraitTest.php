<?php

namespace Tests\Unit;

use App\Services\Telemetry\Concerns\NormalizesTelemetry;
use PHPUnit\Framework\TestCase;

class NormalizesTelemetryTraitTest extends TestCase
{
    use NormalizesTelemetry;

    public function test_coalesce_picks_first_non_null(): void
    {
        $payload = ['a' => null, 'b' => 0, 'c' => 'x'];
        $this->assertSame(0, $this->coalesce($payload, ['a','b','c'], 'def'));
        $this->assertSame('x', $this->coalesce($payload, ['a','c'], 'def'));
        $this->assertSame('def', $this->coalesce($payload, ['z'], 'def'));
    }

    public function test_normalize_battery_percent_with_strategies(): void
    {
        $this->assertSame(48, $this->normalizeBatteryPercent(47.3, 'ceil'));
        $this->assertSame(47, $this->normalizeBatteryPercent(47.9, 'floor'));

        // clamp
        $this->assertSame(0,   $this->normalizeBatteryPercent(-5, 'ceil'));
        $this->assertSame(100, $this->normalizeBatteryPercent(150.1, 'floor'));
    }

    public function test_normalize_float_precision(): void
    {
        $this->assertSame(-119.27, $this->normalizeFloat(-119.2749, 2));
        $this->assertSame(2.718,   $this->normalizeFloat(2.718281828, 3));
    }

    public function test_normalize_timestamp_default(): void
    {
        $now = now();
        $this->assertInstanceOf(\DateTimeInterface::class, $this->normalizeTimestamp(null, $now));

        $ts = $this->normalizeTimestamp('2025-10-22T10:00:00Z', $now);
        $this->assertSame('2025-10-22 10:00:00', $ts->utc()->format('Y-m-d H:i:s'));
    }
}
