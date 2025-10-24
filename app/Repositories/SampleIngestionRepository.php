<?php

namespace App\Repositories;

use App\Contracts\SampleIngestionRepositoryInterface;
use App\Models\MarineLab;
use Illuminate\Support\Facades\DB;

class SampleIngestionRepository implements SampleIngestionRepositoryInterface
{
    public function getLabByAlias(?string $alias): null|MarineLab
    {
        if (!$alias) {
            return null;
        }

        return MarineLab::query()
            ->where('alias', $alias)
            ->first();
    }

    /**
     * Insere registros em massa na tabela de amostras
     *
     * @param array $records
     * @return void
     */
    public function insertSamples(array $records): void
    {
        if (empty($records)) {
            return;
        }

        DB::table('microplastic_samples')->insert($records);
    }
}
