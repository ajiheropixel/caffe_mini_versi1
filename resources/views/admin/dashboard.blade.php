@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-2xl font-bold">Dashboard</h1>
</div>

<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
    <div class="bg-blue-100 p-4 rounded-lg text-center">
        <div class="text-3xl font-bold text-blue-800">{{ $totalOrders ?? 0 }}</div>
        <div class="text-gray-600">Total Pesanan</div>
    </div>
    <div class="bg-green-100 p-4 rounded-lg text-center">
        <div class="text-3xl font-bold text-green-800">Rp {{ number_format($totalRevenue ?? 0, 0, ',', '.') }}</div>
        <div class="text-gray-600">Total Pendapatan</div>
    </div>
    <div class="bg-yellow-100 p-4 rounded-lg text-center">
        <div class="text-3xl font-bold text-yellow-800">{{ $totalMenus ?? 0 }}</div>
        <div class="text-gray-600">Menu Tersedia</div>
    </div>
    <div class="bg-purple-100 p-4 rounded-lg text-center">
        <div class="text-3xl font-bold text-purple-800">{{ $totalTables ?? 0 }}</div>
        <div class="text-gray-600">Total Meja</div>
    </div>
</div>

<h2 class="text-xl font-bold mb-4">📋 Pesanan Terbaru</h2>
<div class="overflow-x-auto">
    <table class="w-full border">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-2 border">Kode Pesanan</th>
                <th class="p-2 border">Total</th>
                <th class="p-2 border">Status</th>
                <th class="p-2 border">Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($recentOrders ?? [] as $order)
            <tr>
                <td class="p-2 border text-center">{{ $order->kode_pesanan }}</td>
                <td class="p-2 border text-right">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                <td class="p-2 border text-center">
                    <span class="px-2 py-1 rounded text-xs {{ $order->status == 'dibayar' ? 'bg-green-200 text-green-800' : 'bg-yellow-200 text-yellow-800' }}">
                        {{ $order->status }}
                    </span>
                </td>
                <td class="p-2 border text-center">{{ $order->created_at->format('d/m/Y H:i') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="p-4 text-center text-gray-400">Belum ada pesanan</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection