<?php

/*
|--------------------------------------------------------------------------
| Pages and who can open them
|--------------------------------------------------------------------------
| Each page has its own permission: "page.<key>" (e.g. page.dashboard).
| 'roles' = which roles get that permission.
|
| 'custom' => true means the page has its own controller in routes/web.php
| (otherwise it shows the "Coming soon" page).
|
| After changing this file run:  php artisan db:seed --class=PermissionSeeder
*/

return [
    'signup' => [
        'title' => 'Sign up a user',
        'url' => '/signup',
        'roles' => ['owner'],
        'custom' => true,
    ],
    'dashboard' => [
        'title' => 'Dashboard',
        'url' => '/dashboard',
        'roles' => ['owner'],
    ],
    'customers' => [
        'title' => 'Customers',
        'url' => '/customers',
        'roles' => ['owner', 'office_staff'],
        'custom' => true,
    ],
    'routes' => [
        'title' => 'Routes',
        'url' => '/routes',
        'roles' => ['owner', 'office_staff'],
        'custom' => true,
    ],
    'prices' => [
        'title' => 'Prices',
        'url' => '/prices',
        'roles' => ['owner'],
    ],
    'billing' => [
        'title' => 'Billing',
        'url' => '/billing',
        'roles' => ['office_staff'],
    ],
    'my-routes' => [
        'title' => 'My routes',
        'url' => '/my-routes',
        'roles' => ['collector'],
    ],
    'payments' => [
        'title' => 'Payments',
        'url' => '/payments',
        'roles' => ['collector'],
    ],
];
