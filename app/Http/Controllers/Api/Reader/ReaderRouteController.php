<?php

namespace App\Http\Controllers\Api\Reader;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class ReaderRouteController extends Controller
{
    /**
     * hal API ba3do msakkar la ykoun l auth w l database ready.
     * ma mnfarje data abl ma net2akkad men l reader.
     */
    public function __invoke(): JsonResponse
    {
        return response()->json([
            'code' => 'ROUTE_NOT_READY',
            'message' => 'Assigned route information is not available yet.',
            'retryable' => true,
        ], 503);
    }
}