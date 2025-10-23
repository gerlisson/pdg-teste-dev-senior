<?php

namespace App\Contracts;

use App\Models\MarineLab;

interface SampleIngestionRepositoryInterface
{
    public function getLabByAlias(string $alias): null|MarineLab;

    public function insertSamples(array $records): void;
}
