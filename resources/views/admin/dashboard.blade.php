@extends('layouts.admin')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">📊 Dashboard</h1>
        <div class="text-sm text-gray-500">
            {{ now()->format('d F Y H:i') }}
        </div>
    </div>

    <!-- Statistik Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white p-4 rounded-lg shadow">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm opacity-80">Total Pesanan</p>
                    <p class="text-3xl font-bold">{{ $totalOrders ?? 0 }}</p>
                </div>
                <div class="text-4xl opacity-80">📋</div>
            </div>
        </div>

        <div class="bg-gradient-to-r from-green-500 to-green-600 text-white p-4 rounded-lg shadow">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm opacity-80">Total Pendapatan</p>
                    <p class="text-3xl font-bold">Rp {{ number_format($totalRevenue ?? 0, 0, ',', '.') }}</p>
                </div>
                <div class="text-4xl opacity-80">💰</div>
            </div>
        </div>

        <div class="bg-gradient-to-r from-yellow-500 to-yellow-600 text-white p-4 rounded-lg shadow">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm opacity-80">Menu Tersedia</p>
                    <p class="text-3xl font-bold">{{ $totalMenus ?? 0 }}</p>
                </div>
                <div class="text-4xl opacity-80">🍽️</div>
            </div>
        </div>

        <div class="bg-gradient-to-r from-purple-500 to-purple-600 text-white p-4 rounded-lg shadow">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm opacity-80">Total Meja</p>
                    <p class="text-3xl font-bold">{{ $totalTables ?? 0 }}</p>
                </div>
                <div class="text-4xl opacity-80">🪑</div>
            </div>
        </div>
    </div>

    <!-- Pesanan Terbaru -->
    <div class="bg-white border rounded-lg overflow-hidden">
        <div class="bg-gray-50 px-4 py-3 border-b">
            <h2 class="font-bold text-lg">📋 Pesanan Terbaru</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-3 text-left">Kode Pesanan</th>
                        <th class="p-3 text-left">Total</th>
                        <th class="p-3 text-left">Status</th>
                        <th class="p-3 text-left">Tanggal</th>
                        <th class="p-3 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentOrders ?? [] as $order)
                        <tr class="border-t hover:bg-gray-50 transition">
                            <td class="p-3 font-mono text-sm">{{ $order->kode_pesanan }}</td>
                            <td class="p-3 font-bold text-brown">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                            <td class="p-3">
                                <span
                                    class="px-2 py-1 rounded text-xs {{ $order->status == 'dibayar' ? 'bg-green-200 text-green-800' : ($order->status == 'pending' ? 'bg-yellow-200 text-yellow-800' : 'bg-gray-200 text-gray-800') }}">
                                    {{ $order->status == 'dibayar' ? '✅ Dibayar' : ($order->status == 'pending' ? '⏳ Pending' : '📦 Selesai') }}
                                </span>
                            </td>
                            <td class="p-3 text-sm text-gray-500">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            <td class="p-3">
                                <a href="{{ route('nota', $order->kode_pesanan) }}"
                                    class="text-blue-600 hover:underline text-sm">
                                    🧾 Lihat Nota
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-8 text-center text-gray-400">
                                📭 Belum ada pesanan
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Informasi Tambahan -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-6">
        <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
            <h3 class="font-bold text-blue-800 mb-2">💡 Tips Cepat</h3>
            <ul class="text-sm text-blue-700 space-y-1">
                <li>• Kelola menu di menu <strong>Manajemen Menu</strong></li>
                <li>• Tambah meja baru di menu <strong>Manajemen Meja</strong></li>
                <li>• QR Code otomatis untuk setiap meja</li>
            </ul>
        </div>
        <div class="bg-green-50 p-4 rounded-lg border border-green-200">
            <h3 class="font-bold text-green-800 mb-2">📈 Statistik Cepat</h3>
            <ul class="text-sm text-green-700 space-y-1">
                <li>• Pesanan hari ini: <strong>{{ $todayOrders ?? 0 }}</strong></li>
                <li>• Meja tersedia: <strong>{{ $availableTables ?? 0 }}</strong></li>
                <li>• Meja terisi: <strong>{{ $occupiedTables ?? 0 }}</strong></li>
            </ul>
        </div>
    </div>
@endsection
