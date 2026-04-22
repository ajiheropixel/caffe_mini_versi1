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
    </style>
</head>

<body class="bg-gray-100">
    <nav class="bg-brown text-white p-4">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold">☕ CaffeMini Admin</h1>
            <div class="space-x-4">
                <span>{{ Auth::user()->name ?? 'Admin' }}</span>
                <a href="{{ url('/') }}" class="hover:underline">Home</a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="hover:underline">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-6">
        <div class="flex gap-6">
            <!-- Sidebar -->
            <div class="w-64 bg-white rounded-lg shadow p-4 h-fit">
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('admin.dashboard') }}" class="block p-2 hover:bg-gray-100 rounded transition">
                            📊 Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.menu.index') }}"
                            class="block p-2 hover:bg-gray-100 rounded transition">
                            🍽️ Manajemen Menu
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.tables.index') }}"
                            class="block p-2 hover:bg-gray-100 rounded transition">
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
</body>

</html>
