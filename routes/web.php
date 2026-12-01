<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\SignupController;
use App\Livewire\Routes\Index as RoutesIndex;
use App\Livewire\Subscribers\Index as SubscribersIndex;
use App\Livewire\Subscribers\Show as SubscribersShow;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/home');

// ---- Login / logout ----
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    // At most 5 login tries per minute (the 6th is blocked) — see AppServiceProvider.
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');
});

Route::middleware(['auth', 'active'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // After login: who the user is + the pages they may open
    Route::get('/home', HomeController::class)->name('home');

    // Every logged-in user: change their own password (only the password).
    Route::get('/password', [PasswordController::class, 'edit'])->name('password.edit');
    Route::put('/password', [PasswordController::class, 'update'])->name('password.update');

    // Only the owner (permission page.signup): create accounts for other users.
    Route::middleware('permission:page.signup')->group(function () {
        Route::get('/signup', [SignupController::class, 'create'])->name('signup.create');
        Route::post('/signup', [SignupController::class, 'store'])->name('signup.store')->middleware('throttle:6,1');
        // Step 2: type the 6-digit code that was sent by email / SMS
        Route::get('/signup/verify', [SignupController::class, 'showVerify'])->name('signup.verify');
        Route::post('/signup/verify', [SignupController::class, 'verify'])->name('signup.verify.check');
        Route::post('/signup/resend', [SignupController::class, 'resend'])->name('signup.resend');
        Route::post('/signup/cancel', [SignupController::class, 'cancel'])->name('signup.cancel');
    });
    // R1 pages (Livewire), each locked by its own permission like the other pages.
    Route::middleware('permission:page.customers')->group(function () {
        Route::get('/customers', SubscribersIndex::class);
        Route::get('/customers/{id}', SubscribersShow::class)->whereNumber('id');
    });
    Route::get('/routes', RoutesIndex::class)->middleware('permission:page.routes');

    // One route per page in config/pages.php, each locked by its own permission.
    // A user without the permission gets "403 Forbidden".
    foreach (array_filter(config('pages'), fn ($p) => empty($p['custom'])) as $key => $page) {
        Route::get($page['url'], PageController::class)
            ->defaults('page', $key)
            ->middleware("permission:page.{$key}")
            ->name("pages.{$key}");
    }
});
