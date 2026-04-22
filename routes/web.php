<?php

use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\NotaController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\TableController;
use App\Models\Table;
use App\Http\Controllers\OrderHistoryController;
use App\Models\Menu;

// Halaman utama customer
Route::get('/', [OrderController::class, 'index'])->name('home');

// QR Code - Pesan dari meja
Route::get('/meja/{token}', function ($token) {
    $table = Table::where('qr_token', $token)->firstOrFail();
    $menus = Menu::all();
    return view('order', compact('table', 'menus'));
})->name('menu.table');

// Proses pesanan & pembayaran
Route::post('/order/store', [OrderController::class, 'store']);
Route::get('/payment/{kode}', [PaymentController::class, 'index'])->name('payment');
Route::post('/payment/process', [PaymentController::class, 'process'])->name('payment.process');
Route::get('/nota/{kode}', [NotaController::class, 'show'])->name('nota');

// Admin Panel (hanya untuk role admin)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Menu Management
    Route::resource('/menu', MenuController::class);
    
    // Tables Management
    Route::resource('/tables', TableController::class);
    Route::post('/tables/{table}/regenerate-qr', [TableController::class, 'regenerateQr'])->name('tables.regenerate-qr');
});

// Auth routes (login, register) dari Breeze
require __DIR__.'/auth.php';// Riwayat pesanan
Route::get('/orders/history', [OrderHistoryController::class, 'index'])->name('orders.history');