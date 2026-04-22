<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>CaffeMini - Pesan Online</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .bg-brown {
            background-color: #6F4E37;
        }

        .text-brown {
            color: #6F4E37;
        }

        .active-nav {
            background-color: #6F4E37;
            color: white;
        }
    </style>
</head>

<body class="bg-gray-100">

    <!-- ==================== NAVBAR NAVIGASI ==================== -->
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-3">
                <!-- Logo -->
                <div class="flex items-center space-x-2">
                    <span class="text-2xl">☕</span>
                    <span class="font-bold text-xl text-brown">CaffeMini</span>
                </div>

                <!-- Menu Navigasi Desktop -->
                <div class="hidden md:flex space-x-6">
                    <a href="{{ url('/') }}"
                        class="px-3 py-2 rounded-lg transition {{ request()->is('/') ? 'bg-brown text-white' : 'text-gray-600 hover:bg-gray-100' }}">
                        🏠 Home
                    </a>
                    <a href="{{ url('/orders/history') }}"
                        class="px-3 py-2 rounded-lg transition text-gray-600 hover:bg-gray-100">
                        📋 Riwayat Pesanan
                    </a>
                    @auth
                        @if (Auth::user()->role == 'admin')
                            <a href="{{ route('admin.dashboard') }}"
                                class="px-3 py-2 rounded-lg transition text-gray-600 hover:bg-gray-100">
                                🔧 Admin Panel
                            </a>
                        @endif
                        <a href="{{ route('logout') }}"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                            class="px-3 py-2 rounded-lg transition text-red-600 hover:bg-red-50">
                            🚪 Logout
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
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
                    <a href="{{ url('/') }}"
                        class="px-3 py-2 rounded-lg {{ request()->is('/') ? 'bg-brown text-white' : 'text-gray-600' }}">🏠
                        Home</a>
                    <a href="{{ url('/orders/history') }}" class="px-3 py-2 rounded-lg text-gray-600">📋 Riwayat
                        Pesanan</a>
                    @auth
                        @if (Auth::user()->role == 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="px-3 py-2 rounded-lg text-gray-600">🔧 Admin
                                Panel</a>
                        @endif
                        <a href="{{ route('logout') }}"
                            onclick="event.preventDefault(); document.getElementById('logout-form-mobile').submit();"
                            class="px-3 py-2 rounded-lg text-red-600">🚪 Logout</a>
                        <form id="logout-form-mobile" action="{{ route('logout') }}" method="POST" class="hidden">@csrf
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="px-3 py-2 rounded-lg text-gray-600">🔑 Login</a>
                        <a href="{{ route('register') }}" class="px-3 py-2 rounded-lg bg-brown text-white">📝 Register</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- ==================== MAIN CONTENT ==================== -->
    <div class="container mx-auto px-4 py-6 max-w-6xl">
        <!-- Header -->
        <div class="bg-brown text-white p-4 rounded-lg mb-6">
            <h1 class="text-3xl font-bold">☕ CaffeMini</h1>
            <p>Pesan dari mana saja, bayar mudah, cetak nota instan</p>
            @if (isset($table))
                <div class="mt-2 bg-white text-brown p-2 rounded inline-block">
                    🪑 Pesanan untuk: {{ $table->nomor_meja }}
                </div>
            @endif
        </div>

        <!-- Quick Action Buttons -->
        <div class="flex gap-3 mb-6 flex-wrap">
            <a href="{{ url('/') }}"
                class="bg-brown text-white px-4 py-2 rounded-lg hover:bg-opacity-90 transition">
                🏠 Refresh Halaman
            </a>
            @auth
                @if (Auth::user()->role == 'admin')
                    <a href="{{ route('admin.dashboard') }}"
                        class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                        🔧 Admin Panel
                    </a>
                @endif
            @endauth
            <button onclick="window.print()"
                class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition">
                🖨️ Print Halaman
            </button>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            <!-- Daftar Menu -->
            <div class="md:col-span-2">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-bold">📋 Menu Kami</h2>
                    <div class="flex gap-2">
                        <button onclick="filterMenu('all')" id="filter-all"
                            class="px-3 py-1 rounded-full text-sm bg-brown text-white">Semua</button>
                        <button onclick="filterMenu('Kopi')" id="filter-kopi"
                            class="px-3 py-1 rounded-full text-sm bg-gray-200 hover:bg-brown hover:text-white transition">☕
                            Kopi</button>
                        <button onclick="filterMenu('Non Kopi')" id="filter-nonkopi"
                            class="px-3 py-1 rounded-full text-sm bg-gray-200 hover:bg-brown hover:text-white transition">🥤
                            Non Kopi</button>
                        <button onclick="filterMenu('Makanan')" id="filter-makanan"
                            class="px-3 py-1 rounded-full text-sm bg-gray-200 hover:bg-brown hover:text-white transition">🍔
                            Makanan</button>
                    </div>
                </div>
                <div id="menu-container" class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    @foreach ($menus as $menu)
                        <div class="menu-item bg-white p-4 rounded-lg shadow hover:shadow-lg transition"
                            data-kategori="{{ $menu->kategori }}">
                            <!-- Gambar Menu -->
                            <div class="h-32 mb-3 rounded overflow-hidden bg-gray-100">
                                @if ($menu->image)
                                    <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->nama }}"
                                        class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-4xl">
                                        @if ($menu->kategori == 'Kopi')
                                            ☕
                                        @elseif($menu->kategori == 'Makanan')
                                            🍔
                                        @else
                                            🥤
                                        @endif
                                    </div>
                                @endif
                            </div>
                            <h3 class="font-bold text-lg">{{ $menu->nama }}</h3>
                            <p class="text-gray-600 text-sm">{{ $menu->kategori }}</p>
                            <p class="text-brown font-bold mt-2">Rp {{ number_format($menu->harga, 0, ',', '.') }}</p>
                            <button
                                onclick="tambahKeKeranjang({{ $menu->id }}, '{{ $menu->nama }}', {{ $menu->harga }})"
                                class="mt-3 bg-blue-600 text-white px-3 py-2 rounded-lg w-full hover:bg-blue-700 transition">
                                + Tambah
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Keranjang Belanja -->
            <div class="bg-white p-4 rounded-lg shadow h-fit sticky top-24">
                <h2 class="font-bold text-xl mb-4">🛒 Pesanan Anda</h2>
                <div id="cart" class="min-h-[200px]"></div>

                <div class="mt-4 space-y-3">
                    <div>
                        <label class="block text-sm font-medium mb-1">Tipe Pesanan</label>
                        <select id="tipe" class="w-full border rounded-lg p-2">
                            <option value="dine_in">Dine In (Makan di tempat)</option>
                            <option value="take_away">Take Away (Bungkus)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Nomor Meja (jika Dine In)</label>
                        @if (isset($table))
                            <input type="number" id="meja"
                                value="{{ str_replace('Meja ', '', $table->nomor_meja) }}"
                                class="w-full border rounded-lg p-2 bg-gray-100" readonly>
                        @else
                            <input type="number" id="meja" placeholder="Contoh: 5"
                                class="w-full border rounded-lg p-2">
                        @endif
                    </div>
                </div>

                <button onclick="simpanPesanan()"
                    class="mt-4 bg-green-600 text-white p-3 rounded-lg w-full font-bold hover:bg-green-700 transition">
                    ✅ Simpan & Lanjut Bayar
                </button>

                <button onclick="resetCart()"
                    class="mt-2 bg-red-500 text-white p-2 rounded-lg w-full text-sm hover:bg-red-600 transition">
                    🗑️ Reset Keranjang
                </button>
            </div>
        </div>
    </div>

    <script>
        let cart = [];

        function filterMenu(kategori) {
            const items = document.querySelectorAll('.menu-item');
            items.forEach(item => {
                if (kategori === 'all' || item.dataset.kategori === kategori) {
                    item.style.display = '';
                } else {
                    item.style.display = 'none';
                }
            });

            // Update active button style
            ['all', 'Kopi', 'Non Kopi', 'Makanan'].forEach(k => {
                const btn = document.getElementById(`filter-${k.toLowerCase().replace(' ', '')}`);
                if (btn) {
                    if (k === kategori) {
                        btn.classList.add('bg-brown', 'text-white');
                        btn.classList.remove('bg-gray-200');
                    } else {
                        btn.classList.add('bg-gray-200');
                        btn.classList.remove('bg-brown', 'text-white');
                    }
                }
            });
        }

        function tambahKeKeranjang(id, nama, harga) {
            let exist = cart.find(item => item.id === id);
            if (exist) {
                exist.qty++;
            } else {
                cart.push({
                    id,
                    nama,
                    harga,
                    qty: 1
                });
            }
            renderCart();
            showNotification(`✓ ${nama} ditambahkan ke keranjang`);
        }

        function renderCart() {
            if (cart.length === 0) {
                document.getElementById('cart').innerHTML =
                    '<p class="text-gray-400 text-center py-8">Belum ada pesanan</p>';
                return;
            }

            let html = '';
            let total = 0;
            cart.forEach(item => {
                let subtotal = item.harga * item.qty;
                total += subtotal;
                html += `
                    <div class="border-b py-3">
                        <div class="flex justify-between">
                            <span class="font-bold">${item.nama}</span>
                            <button onclick="hapusItem(${item.id})" class="text-red-500 text-sm">✕ Hapus</button>
                        </div>
                        <div class="flex justify-between text-sm text-gray-600 mt-1">
                            <div>
                                <button onclick="ubahQty(${item.id}, -1)" class="px-2 bg-gray-200 rounded">-</button>
                                <span class="mx-2">${item.qty}</span>
                                <button onclick="ubahQty(${item.id}, 1)" class="px-2 bg-gray-200 rounded">+</button>
                            </div>
                            <span>Rp ${subtotal.toLocaleString()}</span>
                        </div>
                    </div>
                `;
            });
            html += `
                <div class="mt-3 pt-3 border-t-2 font-bold text-lg flex justify-between">
                    <span>Total</span>
                    <span class="text-brown">Rp ${total.toLocaleString()}</span>
                </div>
            `;
            document.getElementById('cart').innerHTML = html;
        }

        function ubahQty(id, delta) {
            let item = cart.find(item => item.id === id);
            if (item) {
                item.qty += delta;
                if (item.qty <= 0) {
                    hapusItem(id);
                } else {
                    renderCart();
                }
            }
        }

        function hapusItem(id) {
            cart = cart.filter(item => item.id !== id);
            renderCart();
        }

        function resetCart() {
            if (confirm('Yakin ingin mengosongkan keranjang?')) {
                cart = [];
                renderCart();
                showNotification('Keranjang dikosongkan');
            }
        }

        function showNotification(message) {
            // Create notification element
            const notification = document.createElement('div');
            notification.className = 'fixed bottom-4 right-4 bg-green-500 text-white px-4 py-2 rounded-lg shadow-lg z-50';
            notification.innerHTML = message;
            document.body.appendChild(notification);
            setTimeout(() => notification.remove(), 2000);
        }

        async function simpanPesanan() {
            if (cart.length === 0) {
                alert('⚠️ Silakan pilih menu terlebih dahulu!');
                return;
            }

            let tipe = document.getElementById('tipe').value;
            let meja = document.getElementById('meja').value;

            const btn = event.target;
            const originalText = btn.textContent;
            btn.textContent = '⏳ Menyimpan...';
            btn.disabled = true;

            try {
                let res = await fetch('/order/store', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        items: cart,
                        tipe: tipe,
                        meja: meja || null
                    })
                });

                let data = await res.json();
                if (data.success) {
                    window.location.href = `/payment/${data.kode_pesanan}`;
                } else {
                    alert('Gagal menyimpan pesanan!');
                }
            } catch (error) {
                alert('Terjadi kesalahan: ' + error.message);
            } finally {
                btn.textContent = originalText;
                btn.disabled = false;
            }
        }

        // Mobile menu toggle
        document.getElementById('mobile-menu-btn')?.addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });
    </script>
    <!-- Footer -->
    <footer class="bg-white border-t mt-8 py-4">
        <div class="container mx-auto px-4 text-center text-gray-500 text-sm">
            © 2024 CaffeMini - Sistem Pemesanan Kafe Modern
        </div>
    </footer>
</body>

</html>
