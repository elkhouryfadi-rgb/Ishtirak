<?php

namespace App\Services;

class ReaderAccessService
{
    /**
     * mnetsakkad eno l reader 3ando access 3a hal metered subscriber.
     * l user id men l auth, w l route/subscriber men l DB, mesh men l phone.
     * role check ba3do pending ma3 l auth taba3 l team.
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

        // iza l IDs na2sin aw ghalat, mnrefod
        if (
            $routeId === null ||
            $assignedReaderId === null ||
            $subscriberId === null ||
            $subscriberRouteId === null
        ) {
            return $denied;
        }

        // l route lezim tkoun lal reader nafsou
        if ($assignedReaderId !== $authenticatedUserId) {
            return $denied;
        }

        // w l subscriber lezim ykoun bi nafs l route
        if ($subscriberRouteId !== $routeId) {
            return $denied;
        }

        // fixed billing ma baddo meter reading
        if (
            ($subscriber['billing_type'] ?? null) !== 'metered'
        ) {
            return $denied;
        }

        // deleted subscribers ma men2bal readings 3layon
        // iza deleted_at mesh mawjoud, mnrefod lal safety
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
     * mn2bal IDs s7i7a aw numeric strings, bas mesh chi metel 12abc.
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