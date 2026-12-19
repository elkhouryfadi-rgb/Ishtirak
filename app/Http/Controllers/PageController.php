<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Opens a page from config/pages.php. The permission check happens in the route
 * (middleware "permission:page.<key>"), so by the time we get here the user is allowed.
 * The page content itself is built by the rest of the team.
 */
class PageController extends Controller
{
    public function __invoke(Request $request, string $page): View
    {
        return view('page', [
            'user' => $request->user(),
            'title' => config("pages.{$page}.title"),
        ]);
    }
}
