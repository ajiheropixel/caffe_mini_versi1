<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\Menu;
use App\Models\Table;

class DashboardController extends Controller
{
    public function index()
    {
        $totalOrders = Pesanan::count();
        $totalRevenue = Pesanan::where('status', 'dibayar')->sum('total');
        $totalMenus = Menu::count();
        $totalTables = Table::count();
        
        $recentOrders = Pesanan::with('details.menu')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
        
        return view('admin.dashboard', compact(
            'totalOrders', 
            'totalRevenue', 
            'totalMenus', 
            'totalTables', 
            'recentOrders'
        ));
    }
}