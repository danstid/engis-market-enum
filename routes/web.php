<?php

use App\Livewire\Admin\Dashboard;
use Illuminate\Support\Facades\Route;

// ── Public ─────────────────────────────────────────────────────────────────────
Route::get('/', fn () => view('welcome'));
Route::get('/ping', fn () => response()->noContent())->name('ping');

// ── Shop owner payment portal ─────────────────────────────────────────────────
Route::get('/pay', \App\Livewire\Pay\ShopPay::class)->name('pay.shop');
Route::post('/pay/verify', \App\Http\Controllers\Pay\PaystackVerifyController::class)->name('pay.verify');
Route::get('/pay/callback', fn () => redirect()->route('pay.shop'))->name('pay.callback');

// ── Admin panel ────────────────────────────────────────────────────────────────
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
    \App\Http\Middleware\RedirectEnumerators::class,
])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/', Dashboard::class)->name('dashboard');

    // Enumeration
    Route::get('markets',                  \App\Livewire\Admin\Markets\Index::class)->name('markets');
    Route::get('markets/{market}',         \App\Livewire\Admin\Markets\Show::class)->name('markets.show');
    Route::get('verification-queue',       \App\Livewire\Admin\Markets\VerificationQueue::class)->name('verification-queue');
    Route::get('lines',                    \App\Livewire\Admin\Lines\Index::class)->name('lines');
    Route::get('categories',  \App\Livewire\Admin\Categories\Index::class)->name('categories');
    Route::get('shops',       \App\Livewire\Admin\Shops\Index::class)->name('shops');
    Route::get('enumerators', \App\Livewire\Admin\Enumerators\Index::class)->name('enumerators');
    Route::get('enumerators/assign', \App\Livewire\Admin\Enumerators\CreateAssignment::class)->name('enumerators.assign');

    // Finance
    Route::get('bills',       \App\Livewire\Admin\Bills\Index::class)->name('bills');
    Route::get('payments',    \App\Livewire\Admin\Payments\Index::class)->name('payments');
    Route::get('insurance',   \App\Livewire\Admin\Insurance\Index::class)->name('insurance');

    // Operations
    Route::get('notifications', \App\Livewire\Admin\Notifications\Index::class)->name('notifications');
    Route::get('reports',       \App\Livewire\Admin\Reports\Index::class)->name('reports');
    Route::get('reports/print', \App\Http\Controllers\Admin\ReportsPrintController::class)->name('reports.print');
    Route::get('audit-logs',    \App\Livewire\Admin\AuditLogs\Index::class)->name('audit-logs');
    Route::get('users',         \App\Livewire\Admin\Users\Index::class)->name('users');
    Route::get('settings',      \App\Livewire\Admin\Settings\Index::class)->name('settings');
});

// ── Enumerator PWA ────────────────────────────────────────────────────────────
// All routes serve the same SPA shell — Alpine.js handles client-side routing
Route::prefix('enumerator')->name('enumerator.')->group(function () {
    $controller = \App\Http\Controllers\Enumerator\AppController::class;
    Route::get('/',          [$controller, 'index'])->name('index');  // login screen
    
    Route::middleware([
        'auth:sanctum',
        config('jetstream.auth_session'),
        'verified',
    ])->group(function () use ($controller) {
        Route::get('/app',       [$controller, 'app'])->name('app');      // authenticated shell
        Route::get('/app/{any}', [$controller, 'app'])->name('app.any')->where('any', '.*');
    });
    
    Route::get('/manifest.json', [$controller, 'manifest'])->name('manifest');
});

// Redirect /dashboard → /admin
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->get('/dashboard', fn () => redirect()->route('admin.dashboard'))->name('dashboard');
