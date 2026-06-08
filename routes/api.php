<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| IMERMS API Routes
|--------------------------------------------------------------------------
|
| Guard: sanctum
| All routes return JSON (ForceJsonResponse middleware applied globally to api)
|
*/

// ── Public: Authentication ─────────────────────────────────────────────────
Route::prefix('auth')->name('api.auth.')->group(function () {
    Route::post('login', [AuthController::class, 'login'])->name('login');
});

// ── Dashboard chart endpoints (authenticated) ──────────────────────────────
Route::middleware('auth:sanctum')
    ->prefix('dashboard')
    ->name('api.dashboard.')
    ->group(function () {
        Route::get('monthly-revenue',    [\App\Http\Controllers\Api\DashboardController::class, 'monthlyRevenue'])->name('monthly-revenue');
        Route::get('revenue-by-market',  [\App\Http\Controllers\Api\DashboardController::class, 'revenueByMarket'])->name('revenue-by-market');
        Route::get('revenue-by-category',[\App\Http\Controllers\Api\DashboardController::class, 'revenueByCategory'])->name('revenue-by-category');
        Route::get('payment-methods',    [\App\Http\Controllers\Api\DashboardController::class, 'paymentMethods'])->name('payment-methods');
        Route::get('bill-status',        [\App\Http\Controllers\Api\DashboardController::class, 'billStatus'])->name('bill-status');
        Route::get('enumeration-by-market', [\App\Http\Controllers\Api\DashboardController::class, 'enumerationByMarket'])->name('enumeration-by-market');
        Route::get('heatmap',            [\App\Http\Controllers\Api\DashboardController::class, 'heatmap'])->name('heatmap');
    });

// ── Authenticated routes ───────────────────────────────────────────────────
Route::middleware('auth:sanctum')->group(function () {

    // Auth management
    Route::prefix('auth')->name('api.auth.')->group(function () {
        Route::get('me', [AuthController::class, 'me'])->name('me');
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
        Route::post('logout-all', [AuthController::class, 'logoutAll'])->name('logout-all');
        Route::post('refresh', [AuthController::class, 'refresh'])->name('refresh');
    });

    // ── Super Admin + ENGIS Official ──────────────────────────────────────
    Route::middleware('role:super_admin|engis_official')->group(function () {

        // ── v1 Market hierarchy (BUILD_MARKET spec) ───────────────────────
        Route::prefix('v1')->name('api.v1.')->group(function () {
            // Markets
            Route::apiResource('markets', \App\Http\Controllers\Api\MarketController::class);
            Route::post('markets/{market}/verify', [\App\Http\Controllers\Api\MarketController::class, 'verify'])->name('markets.verify');

            // Lines
            Route::get('markets/{market}/lines',              [\App\Http\Controllers\Api\MarketLineController::class, 'index'])->name('markets.lines.index');
            Route::post('markets/{market}/lines',             [\App\Http\Controllers\Api\MarketLineController::class, 'store'])->name('markets.lines.store');
            Route::post('markets/{market}/lines/bulk',        [\App\Http\Controllers\Api\MarketLineController::class, 'bulkStore'])->name('markets.lines.bulk');
            Route::put('markets/{market}/lines/{line}',       [\App\Http\Controllers\Api\MarketLineController::class, 'update'])->name('markets.lines.update');
            Route::delete('markets/{market}/lines/{line}',    [\App\Http\Controllers\Api\MarketLineController::class, 'destroy'])->name('markets.lines.destroy');

            // Stalls
            Route::get('stalls',                              [\App\Http\Controllers\Api\StallController::class, 'index'])->name('stalls.index');
            Route::post('stalls',                             [\App\Http\Controllers\Api\StallController::class, 'store'])->name('stalls.store');
            Route::get('stalls/{stall}',                      [\App\Http\Controllers\Api\StallController::class, 'show'])->name('stalls.show');
            Route::put('stalls/{stall}',                      [\App\Http\Controllers\Api\StallController::class, 'update'])->name('stalls.update');
            Route::put('stalls/{stall}/verify',               [\App\Http\Controllers\Api\StallController::class, 'verify'])->name('stalls.verify');
            Route::delete('stalls/{stall}',                   [\App\Http\Controllers\Api\StallController::class, 'destroy'])->name('stalls.destroy');
            Route::post('stalls/bulk-verify',                 [\App\Http\Controllers\Api\StallController::class, 'bulkVerify'])->name('stalls.bulk-verify');
            Route::post('markets/{market}/stalls/bulk',       [\App\Http\Controllers\Api\StallController::class, 'bulkStore'])->name('markets.stalls.bulk');
        });

        // Markets (legacy — kept for backward compat)
        Route::apiResource('markets', \App\Http\Controllers\Api\MarketController::class);

        // Market Lines (legacy)
        Route::apiResource('markets.lines', \App\Http\Controllers\Api\MarketLineController::class)
            ->shallow();

        // Shop Categories
        Route::apiResource('categories', \App\Http\Controllers\Api\ShopCategoryController::class);

        // Reports & Audit
        Route::prefix('reports')->name('api.reports.')->middleware('permission:view_reports')->group(function () {
            Route::get('summary', [\App\Http\Controllers\Api\ReportController::class, 'summary'])->name('summary');
            Route::get('revenue', [\App\Http\Controllers\Api\ReportController::class, 'revenue'])->name('revenue');
            Route::get('insurance', [\App\Http\Controllers\Api\ReportController::class, 'insurance'])->name('insurance');
        });

        Route::get('audit-logs', [\App\Http\Controllers\Api\AuditLogController::class, 'index'])
            ->middleware('permission:audit_access')
            ->name('api.audit-logs.index');
    });

    // ── Super Admin only ──────────────────────────────────────────────────
    Route::middleware('role:super_admin')->group(function () {
        Route::apiResource('users', \App\Http\Controllers\Api\UserController::class);
        Route::post('users/{user}/assign-role', [\App\Http\Controllers\Api\UserController::class, 'assignRole']);
        Route::post('users/{user}/toggle-active', [\App\Http\Controllers\Api\UserController::class, 'toggleActive']);
    });

    // ── Enumerators (market-restricted) ──────────────────────────────────
    Route::middleware(['role:enumerator|engis_official|super_admin', 'market.access'])
        ->group(function () {
            Route::apiResource('shops', \App\Http\Controllers\Api\ShopController::class)
                ->except(['destroy']);

            Route::post('shops/{shop}/generate-qr', [\App\Http\Controllers\Api\ShopController::class, 'generateQr']);
            Route::get('shops/verify/{token}', [\App\Http\Controllers\Api\ShopController::class, 'verifyByToken'])
                ->withoutMiddleware('market.access')
                ->name('shops.verify');
        });

    // ── Admin: Billing ────────────────────────────────────────────────────
    Route::middleware('role:super_admin|engis_official')
        ->prefix('admin')
        ->name('api.admin.')
        ->group(function () {
            Route::post('bills/generate', [\App\Http\Controllers\Api\BillController::class, 'generateBulk'])->name('bills.generate');
            Route::get('bills', [\App\Http\Controllers\Api\BillController::class, 'index'])->name('bills.index');
            Route::get('bills/{bill}', [\App\Http\Controllers\Api\BillController::class, 'show'])->name('bills.show');
            Route::put('bills/{bill}', [\App\Http\Controllers\Api\BillController::class, 'update'])->name('bills.update');
            Route::delete('bills/{bill}', [\App\Http\Controllers\Api\BillController::class, 'destroy'])->name('bills.destroy');
            Route::post('bills/{bill}/apply-penalty', [\App\Http\Controllers\Api\BillController::class, 'applyPenalty'])->name('bills.penalty');
        });

    // ── Revenue Officers ──────────────────────────────────────────────────
    Route::middleware('role:revenue_officer|super_admin')->group(function () {

        // Bills (legacy resource — kept for backward compat)
        Route::middleware('permission:generate_bills')->group(function () {
            Route::apiResource('bills', \App\Http\Controllers\Api\BillController::class)
                ->except(['store', 'destroy']);
        });

        // Payments
        Route::middleware('permission:process_payments|view_payments')->group(function () {
            Route::post('payments/initialize', [\App\Http\Controllers\Api\PaymentController::class, 'initiateOnline'])->name('api.payments.initialize');
            Route::get('payments/verify/{reference}', [\App\Http\Controllers\Api\PaymentController::class, 'verify'])->name('api.payments.verify');
            Route::post('payments/offline', [\App\Http\Controllers\Api\PaymentController::class, 'recordCash'])->name('api.payments.offline');
            Route::get('payments', [\App\Http\Controllers\Api\PaymentController::class, 'index'])->name('api.payments.index');
            Route::get('payments/{payment}', [\App\Http\Controllers\Api\PaymentController::class, 'show'])->name('api.payments.show');
            Route::get('payments/{payment}/receipt', [\App\Http\Controllers\Api\PaymentController::class, 'receipt'])->name('api.payments.receipt');
        });

        // Insurance
        Route::middleware('permission:manage_insurance')->group(function () {
            Route::apiResource('insurance', \App\Http\Controllers\Api\InsuranceController::class)
                ->except(['destroy']);
        });

        // Notifications
        Route::middleware('permission:send_notifications')->group(function () {
            Route::post('notifications/send', [\App\Http\Controllers\Api\NotificationController::class, 'send']);
            Route::post('notifications/send-bulk', [\App\Http\Controllers\Api\NotificationController::class, 'sendBulk']);
        });
    });

    // ── Payment gateway webhooks (no auth — verified by signature) ────────
    Route::prefix('webhooks')->name('api.webhooks.')->group(function () {
        Route::post('paystack', [\App\Http\Controllers\Api\WebhookController::class, 'paystack'])
            ->name('paystack')
            ->withoutMiddleware('auth:sanctum');
        Route::post('flutterwave', [\App\Http\Controllers\Api\WebhookController::class, 'flutterwave'])
            ->name('flutterwave')
            ->withoutMiddleware('auth:sanctum');
    });

    // ── Shop Owner self-service ───────────────────────────────────────────
    Route::middleware(['role:shop_owner', 'shop.owner'])->prefix('my')->name('api.my.')->group(function () {
        Route::get('shop', [\App\Http\Controllers\Api\ShopOwnerController::class, 'shop'])->name('shop');
        Route::get('bills', [\App\Http\Controllers\Api\ShopOwnerController::class, 'bills'])->name('bills');
        Route::get('payments', [\App\Http\Controllers\Api\ShopOwnerController::class, 'payments'])->name('payments');
        Route::get('receipts', [\App\Http\Controllers\Api\ShopOwnerController::class, 'receipts'])->name('receipts');
        Route::post('pay', [\App\Http\Controllers\Api\ShopOwnerController::class, 'initiatePayment'])
            ->withoutMiddleware('shop.owner')
            ->name('pay');
    });

    // ── Mobile sync (enumerators + revenue officers) ──────────────────────
    Route::middleware('role:enumerator|revenue_officer|super_admin')
        ->prefix('sync')
        ->name('api.sync.')
        ->group(function () {
            Route::post('push', [\App\Http\Controllers\Api\SyncController::class, 'push'])->name('push');
            Route::get('pull', [\App\Http\Controllers\Api\SyncController::class, 'pull'])->name('pull');
        });

    // ── Enumerator dedicated endpoints ────────────────────────────────────
    Route::middleware(['role:enumerator|engis_official|super_admin', 'permission:enumerate_shops'])
        ->prefix('enumerator')
        ->name('api.enumerator.')
        ->group(function () {
            // Markets assigned to this enumerator
            Route::get('markets', [\App\Http\Controllers\Api\EnumeratorController::class, 'markets'])
                ->name('markets');

            // Lines for a specific market
            Route::get('markets/{market}/lines', [\App\Http\Controllers\Api\EnumeratorController::class, 'marketLines'])
                ->name('markets.lines');

            // Sync status — shops created recently
            Route::get('shops/sync', [\App\Http\Controllers\Api\EnumeratorController::class, 'syncStatus'])
                ->name('shops.sync');

            // Bulk sync from offline queue
            Route::post('shops/bulk-sync', [\App\Http\Controllers\Api\EnumeratorController::class, 'bulkSync'])
                ->name('shops.bulk-sync');

            // Shop CRUD
            Route::post('shops', [\App\Http\Controllers\Api\EnumeratorController::class, 'store'])
                ->name('shops.store');
            Route::get('shops/{shop}', [\App\Http\Controllers\Api\EnumeratorController::class, 'show'])
                ->name('shops.show');
            Route::put('shops/{shop}', [\App\Http\Controllers\Api\EnumeratorController::class, 'update'])
                ->name('shops.update');
            Route::patch('shops/{shop}', [\App\Http\Controllers\Api\EnumeratorController::class, 'update'])
                ->name('shops.patch');
            Route::delete('shops/{shop}', [\App\Http\Controllers\Api\EnumeratorController::class, 'destroy'])
                ->name('shops.destroy');
        });
});
