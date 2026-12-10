<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Creates one permission per page in config/pages.php ("page.<key>")
 * and gives each role the pages listed for it there.
 * Safe to run again; permissions that are no longer in the list are removed.
 */
class PermissionSeeder extends Seeder
{
    public const ROLES = ['owner', 'office_staff', 'reader', 'collector'];

    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $pages = config('pages');
        $names = array_map(fn ($key) => "page.{$key}", array_keys($pages));

        foreach ($names as $name) {
            Permission::findOrCreate($name, 'web');
        }
        Permission::where('guard_name', 'web')->whereNotIn('name', $names)->delete();

        foreach (self::ROLES as $role) {
            $allowed = collect($pages)
                ->filter(fn ($page) => in_array($role, $page['roles'], true))
                ->keys()
                ->map(fn ($key) => "page.{$key}");

            Role::findOrCreate($role, 'web')->syncPermissions($allowed);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
