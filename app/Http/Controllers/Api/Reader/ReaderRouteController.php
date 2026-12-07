<?php

namespace App\Http\Controllers\Api\Reader;

use App\Http\Controllers\Controller;
use App\Services\ReaderRouteDataService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;

class ReaderRouteController extends Controller
{
    public function __invoke(
        Request $request,
        ReaderRouteDataService $routeData
    ): JsonResponse {
        $readerId = (int) $request->user()->getAuthIdentifier();

        try {
            $data = $routeData->loadForReader($readerId);

            $data['reader_id'] = $readerId;

            return response()->json($data)
                ->header('Cache-Control', 'private, no-store');
        } catch (RuntimeException $exception) {
            return response()->json([
                'code' => 'ROUTE_UNAVAILABLE',
                'message' => 'Your assigned route is not available. Please contact the office.',
                'retryable' => false,
            ], 409);
        }
    }
}
