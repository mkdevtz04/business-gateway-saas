<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\POSController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\ShiftController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\SuperAdmin;
use App\Http\Controllers\TenantRegistrationController;
use App\Http\Controllers\TenantSettingController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// ── Public landing ─────────────────────────────────────────
Route::get('/', fn () => view('landing'))->name('landing');

// ── Super Admin ────────────────────────────────────────────
Route::prefix('/super')->name('super.')->group(function () {
    Route::get('/login',  [SuperAdmin\AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [SuperAdmin\AuthController::class, 'login'])->name('login.submit')->middleware('throttle:5,1');

    Route::middleware('super.admin')->group(function () {
        Route::post('/logout', [SuperAdmin\AuthController::class, 'logout'])->name('logout');

        Route::get('/dashboard', [SuperAdmin\DashboardController::class, 'index'])->name('dashboard');

        Route::get('/tenants',                          [SuperAdmin\TenantController::class, 'index'])->name('tenants.index');
        Route::get('/tenants/{tenant}',                 [SuperAdmin\TenantController::class, 'show'])->name('tenants.show');
        Route::patch('/tenants/{tenant}/toggle-status', [SuperAdmin\TenantController::class, 'toggleStatus'])->name('tenants.toggle-status');
        Route::post('/tenants/{tenant}/impersonate',    [SuperAdmin\TenantController::class, 'impersonate'])->name('tenants.impersonate');
        Route::delete('/tenants/{tenant}',              [SuperAdmin\TenantController::class, 'destroy'])->name('tenants.destroy');

        Route::post('/stop-impersonating', [SuperAdmin\AuthController::class, 'stopImpersonating'])->name('stop-impersonating');
    });
});

// ── Shop (tenant) onboarding ───────────────────────────────
Route::get('/register',  [TenantRegistrationController::class, 'create'])->name('tenant.register');
Route::post('/register', [TenantRegistrationController::class, 'store'])->name('tenant.register.store');

// ── Tenant-scoped routes ───────────────────────────────────
Route::prefix('/{tenant:slug}')->middleware(['tenant'])->group(function () {

    // Auth routes (login, logout, password reset…)
    require __DIR__ . '/auth.php';

    // Authenticated app routes
    Route::middleware('auth')->group(function () {

        // ── Shifts (all authenticated) ─────────────────────
        Route::get('/shifts/open',    [ShiftController::class, 'open'])->name('shifts.open');
        Route::post('/shifts/open',   [ShiftController::class, 'start'])->name('shifts.start');
        Route::get('/shifts/close',   [ShiftController::class, 'close'])->name('shifts.close');
        Route::post('/shifts/close',  [ShiftController::class, 'finish'])->name('shifts.finish');
        Route::get('/shifts/history', [ShiftController::class, 'history'])->name('shifts.history');

        // ── Settings ────────────────────────────────────────
        Route::middleware('role:admin,owner')->group(function () {
            Route::get('/settings',   [TenantSettingController::class, 'edit'])->name('settings.edit');
            Route::patch('/settings', [TenantSettingController::class, 'update'])->name('settings.update');
        });

        // ── Shared (all roles) ─────────────────────────────
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/profile',    [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile',  [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

        Route::get('/orders',             [OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}',     [OrderController::class, 'show'])->name('orders.show');
        Route::get('/orders/{order}/pdf', [OrderController::class, 'downloadPDF'])->name('orders.pdf');

        Route::get('/products/search', [ProductController::class, 'search'])->name('products.search');

        // ── Owner + Admin ──────────────────────────────────
        Route::middleware('role:admin,owner')->group(function () {
            Route::get('/stocks',            [StockController::class, 'index'])->name('stocks.index');
            Route::get('/stocks/export/csv', [StockController::class, 'exportCsv'])->name('stocks.export.csv');
            Route::get('/stocks/export/pdf', [StockController::class, 'exportPdf'])->name('stocks.export.pdf');

            Route::get('/reports',                 [ReportsController::class, 'index'])->name('reports.index');
            Route::get('/reports/export/orders',   [ReportsController::class, 'exportOrders'])->name('reports.export.orders');
            Route::get('/reports/export/products', [ReportsController::class, 'exportProducts'])->name('reports.export.products');
        });

        // ── Admin only ─────────────────────────────────────
        Route::middleware('role:admin')->group(function () {
            Route::resource('categories', CategoryController::class);
            Route::resource('products',   ProductController::class);
            Route::resource('customers',  CustomerController::class)->except(['create', 'store']);
            Route::resource('users',      UserController::class);
        });

        // ── Clerk: POS & personal sales ────────────────────
        Route::middleware('role:clerk')->group(function () {
            Route::middleware('require.shift')->group(function () {
                Route::get('/pos',           [POSController::class, 'index'])->name('pos.index');
                Route::post('/pos/checkout', [POSController::class, 'checkout'])->name('pos.checkout');
            });
            Route::get('/sales',         [SalesController::class, 'index'])->name('sales.index');
            Route::get('/sales/history', [SalesController::class, 'history'])->name('sales.history');
        });
    });
});
