<?php

use App\Http\Controllers\Api\Reader\ReaderRouteController;
use App\Http\Controllers\Api\Reader\ReadingSyncController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BillPdfController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PayPageController;
use App\Http\Controllers\PeriodBillsPdfController;
use App\Http\Controllers\ReceiptPdfController;
use App\Http\Controllers\SignupController;
use App\Livewire\BillingPage;
use App\Livewire\Routes\Index as RoutesIndex;
use App\Livewire\Subscribers\Index as SubscribersIndex;
use App\Livewire\Subscribers\Show as SubscribersShow;
use App\Livewire\TariffForm;
use App\Support\Navigation;
use Illuminate\Support\Facades\Route;

/*
| Who may open what is set in config/pages.php ('roles').
| Navigation::roles('<page>') turns that into "role:owner|office_staff".
*/

// ---- Subscriber pay page (public, opened from the WhatsApp link) ----
Route::get('/pay/{code}', [PayPageController::class, 'show'])->name('pay.show');
Route::post('/pay/{code}', [PayPageController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('pay.store');

// ---- Login ----
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    // At most 5 login tries per minute (the 6th is blocked) — see AppServiceProvider.
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');
});

Route::middleware(['auth', 'active'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::redirect('/', '/home');

    // After login: who the user is + the pages they may open
    Route::get('/home', HomeController::class)->name('home');

    // Every logged-in user: change their own password.
    Route::get('/password', [PasswordController::class, 'edit'])->name('password.edit');
    Route::put('/password', [PasswordController::class, 'update'])->name('password.update');

    // ---- R0: the owner creates accounts for other users ----
    Route::middleware(Navigation::roles('signup'))->group(function () {
        Route::get('/signup', [SignupController::class, 'create'])->name('signup.create');
        Route::post('/signup', [SignupController::class, 'store'])->name('signup.store')->middleware('throttle:6,1');
        // Step 2: type the 6-digit code that was sent by email / SMS
        Route::get('/signup/verify', [SignupController::class, 'showVerify'])->name('signup.verify');
        Route::post('/signup/verify', [SignupController::class, 'verify'])->name('signup.verify.check');
        Route::post('/signup/resend', [SignupController::class, 'resend'])->name('signup.resend');
        Route::post('/signup/cancel', [SignupController::class, 'cancel'])->name('signup.cancel');
    });

    // ---- R1: subscribers and routes ----
    Route::middleware(Navigation::roles('customers'))->group(function () {
        Route::get('/customers', SubscribersIndex::class)->name('subscribers.index');
        Route::get('/customers/{id}', SubscribersShow::class)->whereNumber('id')->name('subscribers.show');
    });
    Route::get('/routes', RoutesIndex::class)->middleware(Navigation::roles('routes'))->name('routes.index');

    // ---- R2: offline meter reader (phone app) and its sync API ----
    Route::middleware(Navigation::roles('readings'))->group(function () {
        Route::view('/reader', 'reader.index')->name('reader.index');

        Route::prefix('api/reader')->group(function () {
            Route::get('/route', ReaderRouteController::class)->name('reader.route');
            Route::post('/readings/sync', ReadingSyncController::class)->middleware('throttle:sync')->name('reader.sync');
        });
    });

    // ---- R3: tariff and billing (BR-01: only the owner and office staff) ----
    Route::get('/tariff', TariffForm::class)->middleware(Navigation::roles('prices'))->name('tariff');
    Route::get('/billing', BillingPage::class)->middleware(Navigation::roles('billing'))->name('billing.index');

    // Bill PDFs and receipts: owner, office staff, collector
    Route::middleware('role:owner|office_staff|collector')->group(function () {
        Route::get('/bills/{bill}/pdf', BillPdfController::class)->name('bills.pdf');
        Route::get('/billing-periods/{period}/bills.pdf', PeriodBillsPdfController::class)->name('bills.period-pdf');
        Route::get('/payments/{payment}/receipt', ReceiptPdfController::class)->name('receipts.pdf');
    });

    // ---- R4 / R5: dashboard and payments ----
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware(Navigation::roles('dashboard'))
        ->name('dashboard');

    Route::middleware(Navigation::roles('payments'))->group(function () {
        Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
        Route::get('/payments/record', [PaymentController::class, 'pick'])->name('payments.pick');   // must stay ABOVE {payment}
        Route::get('/payments/{payment}', [PaymentController::class, 'show'])->whereNumber('payment')->name('payments.show');

        Route::get('/bills/{bill}/pay', [PaymentController::class, 'create'])->name('payments.create');
        Route::post('/bills/{bill}/pay', [PaymentController::class, 'store'])->name('payments.store');
    });

    // Only the owner and office check Whish / OMT transfers
    Route::middleware('role:owner|office_staff')->group(function () {
        Route::post('/submissions/{submission}/confirm', [PaymentController::class, 'confirm'])->name('payments.confirm');
        Route::post('/submissions/{submission}/reject', [PaymentController::class, 'reject'])->name('payments.reject');
    });

    // Pages in config/pages.php that are not built yet show "Coming soon".
    foreach (array_filter(config('pages'), fn ($p) => empty($p['custom'])) as $key => $page) {
        Route::get($page['url'], PageController::class)
            ->defaults('page', $key)
            ->middleware(Navigation::roles($key))
            ->name("pages.{$key}");
    }
});

Route::get('/reader', function () {
    return view('reader.index');
})->name('reader.index');