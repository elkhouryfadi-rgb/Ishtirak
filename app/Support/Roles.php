<?php

namespace App\Support;

/**
 * The roles in the app and their display names.
 */
class Roles
{
    public const LABELS = [
        'owner' => 'Owner',
        'office_staff' => 'Office staff',
        'collector' => 'Collector',
        'reader' => 'Reader',
    ];

    /** Roles the owner may give when signing up a new user. */
    public const ASSIGNABLE = ['office_staff', 'collector', 'reader'];

    public static function label(string $role): string
    {
        return self::LABELS[$role] ?? ucfirst(str_replace('_', ' ', $role));
    }
}
