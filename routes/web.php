<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\EtalaseController;
use App\Http\Controllers\Admin\ItemController;
use App\Http\Controllers\BagController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// =========================================================================
// POV BUYER / PENGUNJUNG (Publik: Katalog & Detail Barang)
// =========================================================================
Route::get('/', [ShopController::class, 'index'])->name('shop.index');
Route::get('/barang/{item}', [ShopController::class, 'show'])->name('shop.show');

// =========================================================================
// PENGARAH OTOMATIS SETELAH LOGIN / REGISTER
// =========================================================================
Route::get('/dashboard', function () {
    if (Auth::user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('shop.index');
})->middleware('auth')->name('dashboard');

// =========================================================================
// PROFIL PENGGUNA (Admin & Buyer)
// =========================================================================
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// =========================================================================
// POV BUYER (Wajib login & role buyer: Shopping Bag, Checkout, Riwayat)
// =========================================================================
Route::middleware(['auth', 'ensure.role:buyer'])->group(function () {
    Route::get('/bag', [BagController::class, 'index'])->name('bag.index');
    Route::post('/bag/add/{item}', [BagController::class, 'add'])->name('bag.add');
    Route::patch('/bag/update/{item}', [BagController::class, 'update'])->name('bag.update');
    Route::delete('/bag/remove/{item}', [BagController::class, 'remove'])->name('bag.remove');
    Route::post('/checkout', [BagController::class, 'checkout'])->name('bag.checkout');

    Route::get('/pesanan-saya', [ShopController::class, 'orders'])->name('buyer.orders');
});

// =========================================================================
// POV ADMIN (Wajib login & role admin)
// =========================================================================
Route::prefix('admin')->name('admin.')->middleware(['auth', 'ensure.role:admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/penjualan', [AdminDashboardController::class, 'sales'])->name('penjualan.index');

    Route::resource('etalase', EtalaseController::class)->except(['show']);
    Route::resource('item', ItemController::class)->except(['show']);
});

require __DIR__.'/auth.php';
