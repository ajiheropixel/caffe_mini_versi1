<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Pesanan;
use App\Models\DetailPesanan;

class OrderController extends Controller
{
    public function index()
    {
        $menus = Menu::all();
        return view('order', compact('menus'));
    }

    public function store(Request $request)
    {
        $kode = 'INV-' . date('YmdHis') . '-' . rand(100, 999);
        $total = 0;
        
        foreach($request->items as $item) {
            $menu = Menu::find($item['id']);
            $total += $menu->harga * $item['qty'];
        }

        $pesanan = Pesanan::create([
            'kode_pesanan' => $kode,
            'tipe' => $request->tipe,
            'meja' => $request->meja,
            'total' => $total,
            'status' => 'pending'
        ]);

        foreach($request->items as $item) {
            $menu = Menu::find($item['id']);
            $subtotal = $menu->harga * $item['qty'];
            
            DetailPesanan::create([
                'kode_pesanan' => $kode,
                'menu_id' => $item['id'],
                'jumlah' => $item['qty'],
                'subtotal' => $subtotal
            ]);
        }

        return response()->json([
            'success' => true,
            'kode_pesanan' => $kode
        ]);
    }
    public function menuByTable($token)
{
    $meja = Meja::where('qr_token', $token)->firstOrFail();
    $menus = Menu::all();
    
    return view('order', compact('meja', 'menus'));
}
}