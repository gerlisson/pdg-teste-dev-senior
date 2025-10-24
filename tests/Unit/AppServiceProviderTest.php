<?php

namespace Tests\Unit;

use App\Contracts\OceanDriftRepositoryInterface;
use App\Repositories\OceanDriftRepository;
use Illuminate\Support\Facades\App;
use Tests\TestCase;

class AppServiceProviderTest extends TestCase
{
    public function test_ocean_drift_binding_is_registered(): void
    {
        $instance = App::make(OceanDriftRepositoryInterface::class);

        $this->assertInstanceOf(OceanDriftRepository::class, $instance);
    }
}
