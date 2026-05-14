<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\InventoryController;

// 1. Root Redirect
Route::get('/', function () {
    return redirect()->route('login');
});

// Kiosk Routes (Public - No Auth Required)
Route::get('/kiosk', [App\Http\Controllers\KioskController::class, 'index'])->name('kiosk');
Route::post('/kiosk/submit', [App\Http\Controllers\KioskController::class, 'submit'])->name('kiosk.submit');
Route::get('/kiosk/track', [App\Http\Controllers\KioskController::class, 'trackView'])->name('kiosk.track');
Route::get('/track', [App\Http\Controllers\KioskController::class, 'trackSearch'])->name('track.search');
Route::get('/kiosk/dashboard', [App\Http\Controllers\KioskController::class, 'dashboard'])->name('kiosk.dashboard');

// Kiosk API Routes (Public for testing - can add auth later)
Route::get('/kiosk/orders/pending', [App\Http\Controllers\KioskController::class, 'getPendingOrders'])->name('kiosk.orders.pending');
Route::get('/kiosk/orders/active', [App\Http\Controllers\KioskController::class, 'getActiveOrders'])->name('kiosk.orders.active');
Route::post('/kiosk/orders/{order}/process', [App\Http\Controllers\KioskController::class, 'processOrder'])->name('kiosk.orders.process');
Route::post('/kiosk/orders/{order}/complete', [App\Http\Controllers\KioskController::class, 'completeOrder'])->name('kiosk.orders.complete');
Route::post('/kiosk/orders/{order}/ready', [App\Http\Controllers\KioskController::class, 'markOrderReady'])->name('kiosk.orders.ready');
Route::post('/kiosk/orders/{order}/mark-complete', [App\Http\Controllers\KioskController::class, 'markOrderComplete'])->name('kiosk.orders.mark-complete');

// Staff Kiosk Monitor - Allow staff and admin roles
Route::get('/kiosk/monitor', [App\Http\Controllers\KioskController::class, 'staffMonitor'])
    ->middleware(['auth', 'role:staff,admin'])
    ->name('kiosk.monitor');

// Staff orders page - passes initial data to view
Route::middleware(['auth', 'role:staff'])->group(function () {
    Route::get('/staff/orders', [App\Http\Controllers\StaffDashboardController::class, 'orders'])->name('staff.orders');
});

// 2. Protected SparkleClean Routes
Route::middleware(['auth', 'role:staff'])->get('/staff/dashboard', [\App\Http\Controllers\StaffDashboardController::class, 'index'])->name('staff.dashboard');

// Staff Machine Routes
    Route::middleware(['auth', 'role:staff'])->group(function () {
        Route::get('/machines', [\App\Http\Controllers\MachineController::class, 'index'])->name('machines.index');
        Route::get('/machines/{id}', [\App\Http\Controllers\StaffMachineController::class, 'showMachine'])->name('staff.machines.show');
        Route::post('/staff/machines/{machine}/start', [\App\Http\Controllers\StaffMachineController::class, 'startMachine'])->name('staff.machines.start');
        Route::post('/staff/machines/{machine}/complete', [\App\Http\Controllers\StaffMachineController::class, 'completeMachine'])->name('staff.machines.complete');
        Route::post('/staff/machines/{order}/assign/{machine}', [\App\Http\Controllers\StaffMachineController::class, 'assign'])->name('staff.machines.assign');
    });


Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboard', [\App\Http\Controllers\Admin\AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('sales-report', [\App\Http\Controllers\Admin\SalesReportController::class, 'index'])->name('sales-report.index');
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class)->only(['index', 'create', 'store', 'edit', 'update']);
    Route::patch('users/{user}/toggle-status', [\App\Http\Controllers\Admin\UserController::class, 'toggleStatus'])->name('users.toggle-status');
});

Route::middleware(['auth'])->group(function () {

    // Dashboard


    // Orders
    Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/orders/store', [OrderController::class, 'store'])->name('orders.store');

    // Track Order (Cleaned up to one named route)
    Route::get('/track-order', [OrderController::class, 'index'])->name('orders.search');

// Inventory Management

Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
    Route::post('/inventory', [InventoryController::class, 'store'])->name('inventory.store');
    Route::delete('/inventory/{inventory}', [InventoryController::class, 'destroy'])->name('inventory.destroy');

// Active Orders Management
Route::middleware(['auth'])->prefix('active-orders')->name('active-orders.')->group(function () {
        Route::get('/', [\App\Http\Controllers\ActiveOrdersController::class, 'index'])->name('index');
        Route::post('/', [\App\Http\Controllers\ActiveOrdersController::class, 'store'])->name('store');
        Route::post('/{order}/next', [\App\Http\Controllers\ActiveOrdersController::class, 'moveToNext'])->name('next');
        Route::post('/{order}/ready', [\App\Http\Controllers\ActiveOrdersController::class, 'markReady'])->name('ready');
        Route::post('/{order}/paid', [\App\Http\Controllers\ActiveOrdersController::class, 'markPaid'])->name('paid');
        Route::post('/{order}/picked-up', [\App\Http\Controllers\ActiveOrdersController::class, 'markPickedUp'])->name('picked-up');
        Route::post('/{order}/complete', [\App\Http\Controllers\ActiveOrdersController::class, 'markComplete'])->name('complete');
        Route::delete('/{order}', [\App\Http\Controllers\ActiveOrdersController::class, 'cancel'])->name('cancel');
    });

// Reports
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

    // Profile Management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
