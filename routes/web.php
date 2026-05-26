<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Consumer;
use App\Http\Controllers\MarketplaceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Prosumer;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('welcome'))->name('home');

Route::get('/marketplace', [MarketplaceController::class, 'index'])->name('marketplace.index');
Route::get('/marketplace/{listing}', [MarketplaceController::class, 'show'])->name('marketplace.show');

Route::get('/dashboard', function () {
    $role = auth()->user()->role;
    $value = $role instanceof \BackedEnum ? $role->value : $role;
    return redirect()->route(match ($value) {
        'prosumer' => 'prosumer.dashboard',
        'admin'    => 'admin.dashboard',
        default    => 'consumer.dashboard',
    });
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified', 'role:prosumer'])
    ->prefix('prosumer')->name('prosumer.')->group(function () {
        Route::get('/dashboard', [Prosumer\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/listings', [Prosumer\ListingController::class, 'index'])->name('listings.index');
        Route::get('/listings/create', [Prosumer\ListingController::class, 'create'])->name('listings.create');
    });

Route::middleware(['auth', 'verified', 'role:consumer'])
    ->prefix('consumer')->name('consumer.')->group(function () {
        Route::get('/dashboard', [Consumer\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/orders', [Consumer\OrderController::class, 'index'])->name('orders.index');
    });

Route::middleware(['auth', 'verified', 'role:admin'])
    ->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/users', [Admin\UserController::class, 'index'])->name('users.index');
        Route::get('/settlements', [Admin\SettlementController::class, 'index'])->name('settlements.index');
    });

require __DIR__.'/auth.php';
