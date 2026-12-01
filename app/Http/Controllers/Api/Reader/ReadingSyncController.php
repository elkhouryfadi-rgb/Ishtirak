<?php

namespace App\Http\Controllers\Api\Reader;

use App\Http\Controllers\Controller;
use App\Http\Requests\Reader\SyncReadingsRequest;
use Illuminate\Http\JsonResponse;

class ReadingSyncController extends Controller
{
    /**
     * l sync API ba3do off la ykoun l auth w l DB ready.
     * ma mn2oul synced ella iza l server 2eblit l reading.
     */
    public function __invoke(
        SyncReadingsRequest $request
    ): JsonResponse {
        return response()->json([
            'code' => 'SYNC_NOT_READY',
            'message' => 'Synchronization is not available yet. Keep your readings saved on this device.',
            'retryable' => true,
        ], 503);
    }
}
