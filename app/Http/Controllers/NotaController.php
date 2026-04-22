<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;

class NotaController extends Controller
{
    public function show($kode)
    {
        $pesanan = Pesanan::with(['details.menu', 'pembayaran'])
            ->where('kode_pesanan', $kode)
            ->firstOrFail();
            
        return view('nota', compact('pesanan'));
    }
    
    // API untuk ambil data nota (jika perlu dari mobile)
    public function api($kode)
    {
        $pesanan = Pesanan::with(['details.menu', 'pembayaran'])
            ->where('kode_pesanan', $kode)
            ->firstOrFail();
            
        return response()->json([
            'success' => true,
            'data' => $pesanan
        ]);
    }
}