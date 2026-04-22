<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CaffeMini - Riwayat Pesanan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .bg-brown {
            background-color: #6F4E37;
        }
    </style>
</head>

<body class="bg-gray-100">

    <!-- Navbar sama seperti di order.blade.php -->
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-3">
                <a href="{{ url('/') }}" class="flex items-center space-x-2">
                    <span class="text-2xl">☕</span>
                    <span class="font-bold text-xl text-brown">CaffeMini</span>
                </a>
                <div class="hidden md:flex space-x-6">
                    <a href="{{ url('/') }}" class="px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-100">🏠
                        Home</a>
                    <a href="{{ url('/orders/history') }}" class="px-3 py-2 rounded-lg bg-brown text-white">📋 Riwayat
                        Pesanan</a>
                    @auth
                        @if (Auth::user()->role == 'admin')
                            <a href="{{ route('admin.dashboard') }}"
                                class="px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-100">🔧 Admin Panel</a>
                        @endif
                        <a href="{{ route('logout') }}"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                            class="px-3 py-2 rounded-lg text-red-600">🚪 Logout</a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
                    @else
                        <a href="{{ route('login') }}" class="px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-100">🔑
                            Login</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-6 max-w-4xl">
        <div class="bg-white rounded-lg shadow p-6">
            <h1 class="text-2xl font-bold mb-6">📋 Riwayat Pesanan</h1>

            @if ($orders->count() > 0)
                <div class="space-y-4">
                    @foreach ($orders as $order)
                        <div class="border rounded-lg p-4 hover:shadow transition">
                            <div class="flex justify-between items-start">
                                <div>
                                    <p class="font-bold text-lg">{{ $order->kode_pesanan }}</p>
                                    <p class="text-gray-600 text-sm">{{ $order->created_at->format('d/m/Y H:i') }}</p>
                                    <p class="text-sm mt-1">
                                        Tipe: {{ $order->tipe == 'dine_in' ? 'Dine In' : 'Take Away' }}
                                        @if ($order->meja)
                                            | Meja: {{ $order->meja }}
                                        @endif
                                    </p>
                                </div>
                                <div class="text-right">
                                    <p class="font-bold text-brown">Rp {{ number_format($order->total, 0, ',', '.') }}
                                    </p>
                                    <p class="text-sm">
                                        <span
                                            class="px-2 py-1 rounded text-xs {{ $order->status == 'dibayar' ? 'bg-green-200 text-green-800' : 'bg-yellow-200 text-yellow-800' }}">
                                            {{ $order->status }}
                                        </span>
                                    </p>
                                    @if ($order->status == 'dibayar')
                                        <a href="{{ route('nota', $order->kode_pesanan) }}"
                                            class="text-blue-600 text-sm hover:underline mt-1 inline-block">
                                            🧾 Lihat Nota
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-6">
                    {{ $orders->links() }}
                </div>
            @else
                <div class="text-center py-8 text-gray-400">
                    <p class="text-4xl mb-2">📭</p>
                    <p>Belum ada riwayat pesanan</p>
                    <a href="{{ url('/') }}" class="mt-4 inline-block bg-brown text-white px-4 py-2 rounded">
                        Mulai Pesan
                    </a>
                </div>
            @endif
        </div>
    </div>
</body>

</html>
