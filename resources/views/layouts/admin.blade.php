<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>CaffeMini - Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .bg-brown {
            background-color: #6F4E37;
        }

        .text-brown {
            color: #6F4E37;
        }

        .border-brown {
            border-color: #6F4E37;
        }

        .hover-bg-brown:hover {
            background-color: #6F4E37;
        }
    </style>
</head>

<body class="bg-gray-100">

    <!-- ==================== NAVBAR SAMA SEPERTI CUSTOMER ==================== -->
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-3">
                <!-- Logo -->
                <a href="{{ url('/') }}" class="flex items-center space-x-2">
                    <span class="text-2xl">☕</span>
                    <span class="font-bold text-xl text-brown">CaffeMini</span>
                </a>

                <!-- Menu Navigasi Desktop -->
                <div class="hidden md:flex space-x-6">
                    <a href="{{ url('/') }}"
                        class="px-3 py-2 rounded-lg transition text-gray-600 hover:bg-gray-100">
                        🏠 Home
                    </a>
                    <a href="{{ url('/orders/history') }}"
                        class="px-3 py-2 rounded-lg transition text-gray-600 hover:bg-gray-100">
                        📋 Riwayat Pesanan
                    </a>
                    @auth
                        @if (Auth::user()->role == 'admin')
                            <a href="{{ route('admin.dashboard') }}"
                                class="px-3 py-2 rounded-lg transition bg-brown text-white">
                                🔧 Admin Panel
                            </a>
                        @endif
                        <a href="{{ route('logout') }}"
                            onclick="event.preventDefault(); document.getElementById('logout-form-nav').submit();"
                            class="px-3 py-2 rounded-lg transition text-red-600 hover:bg-red-50">
                            🚪 Logout
                        </a>
                        <form id="logout-form-nav" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
                    @else
                        <a href="{{ route('login') }}"
                            class="px-3 py-2 rounded-lg transition text-gray-600 hover:bg-gray-100">
                            🔑 Login
                        </a>
                        <a href="{{ route('register') }}"
                            class="px-3 py-2 rounded-lg transition bg-brown text-white hover:bg-opacity-90">
                            📝 Register
                        </a>
                    @endauth
                </div>

                <!-- Mobile Menu Button -->
                <button id="mobile-menu-btn" class="md:hidden text-gray-600 focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>

            <!-- Mobile Menu -->
            <div id="mobile-menu" class="hidden md:hidden pb-4">
                <div class="flex flex-col space-y-2">
                    <a href="{{ url('/') }}" class="px-3 py-2 rounded-lg text-gray-600">🏠 Home</a>
                    <a href="{{ url('/orders/history') }}" class="px-3 py-2 rounded-lg text-gray-600">📋 Riwayat
                        Pesanan</a>
                    @auth
                        @if (Auth::user()->role == 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="px-3 py-2 rounded-lg bg-brown text-white">🔧
                                Admin Panel</a>
                        @endif
                        <a href="{{ route('logout') }}"
                            onclick="event.preventDefault(); document.getElementById('logout-form-mobile-nav').submit();"
                            class="px-3 py-2 rounded-lg text-red-600">🚪 Logout</a>
                        <form id="logout-form-mobile-nav" action="{{ route('logout') }}" method="POST" class="hidden">
                            @csrf</form>
                    @else
                        <a href="{{ route('login') }}" class="px-3 py-2 rounded-lg text-gray-600">🔑 Login</a>
                        <a href="{{ route('register') }}" class="px-3 py-2 rounded-lg bg-brown text-white">📝 Register</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- ==================== MAIN CONTENT ==================== -->
    <div class="container mx-auto px-4 py-6">
        <!-- Header Admin -->
        <div class="bg-brown text-white p-4 rounded-lg mb-6">
            <h1 class="text-2xl font-bold">🔧 CaffeMini Admin Panel</h1>
            <p>Kelola menu, meja, dan lihat laporan penjualan</p>
            <div class="mt-2 text-sm">
                Login sebagai: <span class="font-bold">{{ Auth::user()->name ?? 'Admin' }}</span>
            </div>
        </div>

        <!-- Quick Action Buttons -->
        <div class="flex gap-3 mb-6 flex-wrap">
            <a href="{{ url('/') }}"
                class="bg-brown text-white px-4 py-2 rounded-lg hover:bg-opacity-90 transition">
                🏠 Kembali ke Home
            </a>
            <button onclick="window.print()"
                class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition">
                🖨️ Print Halaman
            </button>
        </div>

        <div class="flex gap-6 flex-col md:flex-row">
            <!-- Sidebar -->
            <div class="w-full md:w-64 bg-white rounded-lg shadow p-4 h-fit">
                <div class="font-bold text-lg mb-4 text-brown border-b pb-2">Menu Admin</div>
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('admin.dashboard') }}"
                            class="block p-3 rounded-lg transition {{ request()->routeIs('admin.dashboard') ? 'bg-brown text-white' : 'hover:bg-gray-100 text-gray-700' }}">
                            📊 Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.menu.index') }}"
                            class="block p-3 rounded-lg transition {{ request()->routeIs('admin.menu.*') ? 'bg-brown text-white' : 'hover:bg-gray-100 text-gray-700' }}">
                            🍽️ Manajemen Menu
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.tables.index') }}"
                            class="block p-3 rounded-lg transition {{ request()->routeIs('admin.tables.*') ? 'bg-brown text-white' : 'hover:bg-gray-100 text-gray-700' }}">
                            🪑 Manajemen Meja
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Content -->
            <div class="flex-1 bg-white rounded-lg shadow p-6">
                @if (session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-white border-t mt-8 py-4">
        <div class="container mx-auto px-4 text-center text-gray-500 text-sm">
            © 2024 CaffeMini - Sistem Pemesanan Kafe Modern
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-btn')?.addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });
    </script>
</body>

</html>
