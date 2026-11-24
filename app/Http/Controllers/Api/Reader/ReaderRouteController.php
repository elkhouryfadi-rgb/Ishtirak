<?php

namespace App\Http\Controllers\Api\Reader;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class ReaderRouteController extends Controller
{
    /**
     * Return the authenticated reader's assigned route.
     *
     * This endpoint remains disabled until:
     * - Reader-role authentication is integrated.
     * - Official database tables are available.
     * - The reader's assigned route can be verified.
     * - Subscriber data can be retrieved securely.
     *
     * Never expose subscriber information before
     * authorization has been verified.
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