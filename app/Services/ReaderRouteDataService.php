<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use RuntimeException;

class ReaderRouteDataService
{
    public function __construct(
        private readonly ReaderRouteService $routeService,
        private readonly ReaderAccessService $accessService
    ) {
    }


    public function loadForReader(int $readerId): array
    {
        if ($readerId < 1) {
            throw new RuntimeException(
                'A valid authenticated reader is required.'
            );
        }

        $periods = DB::table('billing_periods')
            ->where('status', 'open')
            ->limit(2)
            ->get(['id', 'period']);

        if ($periods->count() !== 1) {
            throw new RuntimeException(
                'Exactly one open billing period is required.'
            );
        }

        $period = (string) $periods->first()->period;

        $routes = DB::table('reading_routes')
            ->where('reader_id', $readerId)
            ->limit(2)
            ->get(['id', 'name', 'reader_id']);

        if ($routes->count() !== 1) {
            throw new RuntimeException(
                'Exactly one assigned reading route is required.'
            );
        }

        $route = $routes->first();
        $routeId = (int) $route->id;


        $subscribers = DB::table('subscribers')
            ->where('route_id', $routeId)
            ->where('billing_type', 'metered')
            ->whereNull('deleted_at')
            ->orderBy('id')
            ->get([
                'id',
                'route_id',
                'full_name',
                'building',
                'meter_number',
                'billing_type',
                'initial_reading',
                'deleted_at',
            ]);

        $subscriberIds = $subscribers
            ->pluck('id')
            ->all();

        $previousReadings = [];

        if (count($subscriberIds) > 0) {

            $historicalReadings = DB::table('readings as r')
                ->join(
                    'billing_periods as p',
                    'p.id',
                    '=',
                    'r.billing_period_id'
                )
                ->whereIn('r.subscriber_id', $subscriberIds)
                ->where('p.period', '<', $period)
                ->orderByDesc('p.period')
                ->orderByDesc('r.id')
                ->get([
                    'r.subscriber_id',
                    'r.current_value',
                ]);


            foreach ($historicalReadings as $reading) {
                $subscriberId = (int) $reading->subscriber_id;

                if (!array_key_exists(
                    $subscriberId,
                    $previousReadings
                )) {
                    $previousReadings[$subscriberId] =
                        $reading->current_value;
                }
            }
        }

        $preparedSubscribers = [];

        foreach ($subscribers as $subscriber) {

            $access = $this->accessService->checkReadingAccess(
                $readerId,
                [
                    'id' => $routeId,
                    'reader_id' => $route->reader_id,
                ],
                [
                    'id' => $subscriber->id,
                    'route_id' => $subscriber->route_id,
                    'billing_type' => $subscriber->billing_type,
                    'deleted_at' => $subscriber->deleted_at,
                ]
            );

            if (!$access['allowed']) {
                throw new RuntimeException(
                    'Reader access verification failed.'
                );
            }

            $subscriberId = (int) $subscriber->id;

            $previousValue = $previousReadings[$subscriberId]
                ?? $subscriber->initial_reading;

            $preparedSubscribers[] = [
                'id' => $subscriberId,
                'full_name' => $subscriber->full_name,
                'building' => $subscriber->building,
                'meter_number' => $subscriber->meter_number,
                'billing_type' => $subscriber->billing_type,
                'previous_value' => $previousValue,
            ];
        }


        return $this->routeService->prepareRoute(
            $routeId,
            (string) $route->name,
            $period,
            $preparedSubscribers
        );
    }
}