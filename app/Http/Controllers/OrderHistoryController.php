<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;

class OrderHistoryController extends Controller
{
    public function index()
    {
        $orders = Pesanan::with('details.menu')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        return view('order-history', compact('orders'));
    }
}