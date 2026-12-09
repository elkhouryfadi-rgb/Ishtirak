<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * The page right after login: shows who the user is, their role,
 * and links to only the pages their role may open.
 */
class HomeController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        $pages = collect(config('pages'))
            ->filter(fn ($page) => $user->hasAnyRole($page['roles']));

        return view('home', [
            'user' => $user,
            'roles' => $user->getRoleNames(),
            'pages' => $pages,
        ]);
    }
}
