<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pesanan;
use App\Models\Pembayaran;

class PaymentController extends Controller
{
    public function index($kode)
    {
        $pesanan = Pesanan::with('details.menu')->where('kode_pesanan', $kode)->firstOrFail();
        return view('payment', compact('pesanan'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'kode' => 'required',
            'metode' => 'required',
            'jumlah_bayar' => 'required|numeric'
        ]);
        
        $pesanan = Pesanan::where('kode_pesanan', $request->kode)->first();
        
        if($request->jumlah_bayar < $pesanan->total) {
            return back()->with('error', 'Jumlah bayar kurang!');
        }
        
        $kembalian = $request->jumlah_bayar - $pesanan->total;
        
        Pembayaran::create([
            'kode_pesanan' => $request->kode,
            'metode' => $request->metode,
            'jumlah_bayar' => $request->jumlah_bayar,
            'kembalian' => $kembalian
        ]);
        
       // Setelah pembayaran berhasil
return redirect()->route('nota', $request->kode)->with([
    'success' => 'Pembayaran berhasil!',
    'auto_print' => true // trigger print otomatis
]);
    }
}