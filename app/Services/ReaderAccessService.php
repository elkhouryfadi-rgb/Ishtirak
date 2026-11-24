<?php

namespace App\Services;

class ReaderAccessService
{
    /**
     * Check whether an authenticated user is assigned
     * to the route containing a metered subscriber.
     *
     * IMPORTANT:
     * - The user ID must come from Laravel authentication.
     * - Route and subscriber records must come from the server database.
     * - Never trust these values if supplied by the phone.
     *
     * This service does not query or modify the database.
     *
     * Reader-role verification must be enforced separately
     * when the team's authentication system is integrated.
     */
    public function checkReadingAccess(
        int $authenticatedUserId,
        ?array $route,
        ?array $subscriber
    ): array {
        $denied = [
            'allowed' => false,
            'code' => 'READER_ACCESS_DENIED',
            'message' => 'You are not authorized to record this reading.',
        ];

        if ($authenticatedUserId < 1) {
            return $denied;
        }

        if ($route === null || $subscriber === null) {
            return $denied;
        }

        $routeId = $this->positiveId(
            $route['id'] ?? null
        );

        $assignedReaderId = $this->positiveId(
            $route['reader_id'] ?? null
        );

        $subscriberId = $this->positiveId(
            $subscriber['id'] ?? null
        );

        $subscriberRouteId = $this->positiveId(
            $subscriber['route_id'] ?? null
        );

        // Reject missing or malformed database identifiers.
        if (
            $routeId === null ||
            $assignedReaderId === null ||
            $subscriberId === null ||
            $subscriberRouteId === null
        ) {
            return $denied;
        }

        // The route must belong to the authenticated user.
        if ($assignedReaderId !== $authenticatedUserId) {
            return $denied;
        }

        // The subscriber must belong to that same route.
        if ($subscriberRouteId !== $routeId) {
            return $denied;
        }

        // Only metered subscribers need meter readings.
        if (
            ($subscriber['billing_type'] ?? null) !== 'metered'
        ) {
            return $denied;
        }

        // Do not accept readings for deleted subscriptions.
        // Require the field so incomplete records fail closed.
        if (
            !array_key_exists('deleted_at', $subscriber) ||
            $subscriber['deleted_at'] !== null
        ) {
            return $denied;
        }

        return [
            'allowed' => true,
            'code' => 'READER_ACCESS_ALLOWED',
            'message' => 'The subscriber belongs to the assigned reading route.',
        ];
    }

    /**
     * Accept positive IDs supplied as integers or
     * numeric strings by the database.
     *
     * Reject invalid values instead of loosely casting
     * strings such as "12abc" to integer 12.
     */
    private function positiveId(mixed $value): ?int
    {
        if (is_int($value)) {
            return $value > 0 ? $value : null;
        }

        if (
            !is_string($value) ||
            !preg_match('/^[1-9][0-9]*$/D', $value)
        ) {
            return null;
        }

        $id = filter_var(
            $value,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        return $id === false ? null : $id;
    }
}