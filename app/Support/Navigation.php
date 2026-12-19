<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\Route;

/**
 * The menu links a user may see, built from config/pages.php.
 * Every layout (billing, subscribers, payments, login pages) uses this,
 * so the whole app shows the same menu.
 */
class Navigation
{
    /** Roles allowed on a page, for route middleware: "role:owner|office_staff". */
    public static function roles(string $page): string
    {
        return 'role:'.implode('|', config("pages.{$page}.roles"));
    }

    /**
     * @return array<int, array{key: string, title: string, url: string, active: bool}>
     */
    public static function items(?User $user): array
    {
        if (! $user) {
            return [];
        }

        $items = [];

        foreach (config('pages') as $key => $page) {
            if (! $user->hasAnyRole($page['roles'])) {
                continue;
            }

            $route = $page['route'] ?? null;
            $exists = $route && Route::has($route);

            $items[] = [
                'key' => $key,
                'title' => $page['title'],
                'url' => $exists ? route($route) : url($page['url']),
                'active' => request()->is(ltrim($page['url'], '/').'*'),
            ];
        }

        return $items;
    }
}
