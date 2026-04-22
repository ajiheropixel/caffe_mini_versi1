<?php

use App\Http\Controllers\NotaController;
use App\Http\Controllers\OrderController;
use App\Models\Menu;

// API untuk mobile / external
Route::get('/menus', function() {
    return response()->json(\App\Models\Menu::all());
});

Route::get('/nota/{kode}', [NotaController::class, 'api']);
Route::post('/order', [OrderController::class, 'store']);