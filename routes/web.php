<?php

use App\Livewire\Admin\Dashboard;
use Illuminate\Support\Facades\Route;

// ── Public ─────────────────────────────────────────────────────────────────────
Route::get('/', fn () => view('welcome'));

// ── Admin panel ────────────────────────────────────────────────────────────────
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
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

    // Finance
    Route::get('bills',       \App\Livewire\Admin\Bills\Index::class)->name('bills');
    Route::get('payments',    \App\Livewire\Admin\Payments\Index::class)->name('payments');
    Route::get('insurance',   \App\Livewire\Admin\Insurance\Index::class)->name('insurance');

    // Operations
    Route::get('notifications', \App\Livewire\Admin\Notifications\Index::class)->name('notifications');
    Route::get('reports',       \App\Livewire\Admin\Reports\Index::class)->name('reports');
    Route::get('audit-logs',    \App\Livewire\Admin\AuditLogs\Index::class)->name('audit-logs');
    Route::get('users',         \App\Livewire\Admin\Users\Index::class)->name('users');
    Route::get('settings',      \App\Livewire\Admin\Settings\Index::class)->name('settings');
});

// Redirect /dashboard → /admin
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->get('/dashboard', fn () => redirect()->route('admin.dashboard'))->name('dashboard');
