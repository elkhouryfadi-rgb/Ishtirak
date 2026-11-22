<?php

namespace App\Http\Controllers\Api\Reader;

use App\Http\Controllers\Controller;
use App\Http\Requests\Reader\SyncReadingsRequest;
use Illuminate\Http\JsonResponse;

class ReadingSyncController extends Controller
{
    /**
     * Receive a batch of offline meter readings.
     *
     * This endpoint remains disabled until:
     * - Reader authentication and permissions are integrated.
     * - Official database migrations are available.
     * - ReadingService handles database persistence.
     * - Duplicate submissions are handled safely.
     *
     * Never report a reading as synchronized unless
     * the server has actually accepted it.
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
