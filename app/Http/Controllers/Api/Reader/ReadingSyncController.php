<?php

namespace App\Http\Controllers\Api\Reader;

use App\Http\Controllers\Controller;
use App\Http\Requests\Reader\SyncReadingsRequest;
use App\Services\ReadingSyncPersistenceService;
use Illuminate\Http\JsonResponse;

class ReadingSyncController extends Controller
{
    public function __invoke(
        SyncReadingsRequest $request,
        ReadingSyncPersistenceService $syncService
    ): JsonResponse {
        $validated = $request->validated();

        $result = $syncService->syncBatch(
            (int) $request->user()->getAuthIdentifier(),
            $validated['period'],
            $validated['readings']
        );

        return response()->json($result);
    }
}
