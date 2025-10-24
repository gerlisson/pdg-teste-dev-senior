<?php

namespace App\Http\Controllers;

use App\Http\Requests\BulkSampleIngestionRequest;
use App\Jobs\ProcessSampleIngestionJob;
use Illuminate\Http\JsonResponse;

class BulkSampleIngestionController extends Controller
{
    public function __invoke(BulkSampleIngestionRequest $request): JsonResponse
    {
        $payload = $request->validated();

        ProcessSampleIngestionJob::dispatch($payload);

        return response()->json([
            'status' => 'accepted',
            'message' => 'Ingestion started',
            'job_dispatched_at' => now()
        ], 202);
    }
}
