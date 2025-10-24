<?php

namespace App\Services\Telemetry\Concerns;

use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;

trait NormalizesTelemetry
{
    /**
     * Retorna o primeiro valor não-nulo dentre as chaves fornecidas.
     */
    protected function coalesce(array $payload, array $keys, mixed $default = null): mixed
    {
        foreach ($keys as $key) {
            $val = Arr::get($payload, $key);
            if ($val !== null) {
                return $val;
            }
        }
        return $default;
    }

    /**
     * Normaliza bateria para um inteiro [0..100] usando ceil|floor.
     */
    protected function normalizeBatteryPercent(mixed $value, string $strategy = 'ceil'): int
    {
        $num = (float) ($value ?? 0);
        $num = $strategy === 'floor' ? floor($num) : ceil($num);
        $num = (int) $num;

        return max(0, min(100, $num));
    }

    /**
     * Arredonda float com precisão definida.
     */
    protected function normalizeFloat(mixed $value, int $precision): float
    {
        return round((float) ($value ?? 0), $precision);
    }

    /**
     * Converte timestamp ou aplica default.
     */
    protected function normalizeTimestamp(mixed $value, \DateTimeInterface $default): \DateTimeInterface
    {
        return $value ? Carbon::parse($value) : $default;
    }
}
