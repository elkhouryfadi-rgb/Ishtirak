<?php

/*
|--------------------------------------------------------------------------
| Pages and who can open them
|--------------------------------------------------------------------------
| One list for the whole app. It drives:
|   - the routes' role checks (routes/web.php)
|   - the sidebar / menu in every layout (App\Support\Navigation)
|   - the links on the Home page
|   - the "page.<key>" permissions (PermissionSeeder)
|
| 'custom' => true means the page has its own controller in routes/web.php
| (otherwise it shows the "Coming soon" page).
|
| After changing this file run:  php artisan db:seed --class=PermissionSeeder
*/

return [
    'dashboard' => [
        'title' => 'Dashboard',
        'url' => '/dashboard',
        'route' => 'dashboard',
        'roles' => ['owner', 'office_staff'],
        'custom' => true,
    ],
    'customers' => [
        'title' => 'Subscribers',
        'url' => '/customers',
        'route' => 'subscribers.index',
        'roles' => ['owner', 'office_staff'],
        'custom' => true,
    ],
    'routes' => [
        'title' => 'Routes',
        'url' => '/routes',
        'route' => 'routes.index',
        'roles' => ['owner', 'office_staff'],
        'custom' => true,
    ],
    'readings' => [
        'title' => 'Readings',
        'url' => '/reader',
        'route' => 'reader.index',
        'roles' => ['owner', 'reader'],
        'custom' => true,
    ],
    'billing' => [
        'title' => 'Billing',
        'url' => '/billing',
        'route' => 'billing.index',
        'roles' => ['owner', 'office_staff'],
        'custom' => true,
    ],
    'payments' => [
        'title' => 'Payments',
        'url' => '/payments',
        'route' => 'payments.index',
        'roles' => ['owner', 'office_staff', 'collector'],
        'custom' => true,
    ],
    'prices' => [
        'title' => 'Tariff',
        'url' => '/tariff',
        'route' => 'tariff',
        'roles' => ['owner', 'office_staff'],
        'custom' => true,
    ],
    'signup' => [
        'title' => 'Sign up a user',
        'url' => '/signup',
        'route' => 'signup.create',
        'roles' => ['owner'],
        'custom' => true,
    ],
    'my-routes' => [
        'title' => 'My routes',
        'url' => '/my-routes',
        'route' => 'pages.my-routes',
        'roles' => ['collector'],
    ],
];
