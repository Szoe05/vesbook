<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\MenuItemController;

Route::inertia('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');

    Route::prefix('admin')->name('admin.')->middleware('can:admin')->group(function () {
        Route::resource('menu', MenuItemController::class)->only(['index', 'store', 'update', 'destroy', 'create', 'edit']);
        Route::patch('menu/{menu}/availability', [MenuItemController::class, 'toggleAvailability'])->name('menu.toggleAvailability');
    });
});

require __DIR__.'/settings.php';
