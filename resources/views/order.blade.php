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
    </style>
</head>

<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-6 max-w-6xl">
        <!-- Header -->
        <div class="bg-brown text-white p-4 rounded-lg mb-6">
            <h1 class="text-3xl font-bold">☕ CaffeMini</h1>
            <p>Pesan dari mana saja, bayar mudah, cetak nota instan</p>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            <!-- Daftar Menu -->
            <div class="md:col-span-2">
                <h2 class="text-xl font-bold mb-4">📋 Menu Kami</h2>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    @foreach ($menus as $menu)
                        <div class="bg-white p-4 rounded-lg shadow hover:shadow-lg transition">
                            <div class="h-24 bg-gray-200 rounded mb-3 flex items-center justify-center text-4xl">
                                ☕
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
            <div class="bg-white p-4 rounded-lg shadow h-fit sticky top-4">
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
                        <input type="number" id="meja" placeholder="Contoh: 5"
                            class="w-full border rounded-lg p-2">
                    </div>
                </div>

                <button onclick="simpanPesanan()"
                    class="mt-4 bg-green-600 text-white p-3 rounded-lg w-full font-bold hover:bg-green-700 transition">
                    ✅ Simpan & Lanjut Bayar
                </button>
            </div>
        </div>
    </div>

    <script>
        let cart = [];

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
                            <span>${item.qty} x Rp ${item.harga.toLocaleString()}</span>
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

        function hapusItem(id) {
            cart = cart.filter(item => item.id !== id);
            renderCart();
        }

        async function simpanPesanan() {
            if (cart.length === 0) {
                alert('⚠️ Silakan pilih menu terlebih dahulu!');
                return;
            }

            let tipe = document.getElementById('tipe').value;
            let meja = document.getElementById('meja').value;

            const loadingBtn = event.target;
            loadingBtn.textContent = '⏳ Menyimpan...';
            loadingBtn.disabled = true;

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
                loadingBtn.textContent = '✅ Simpan & Lanjut Bayar';
                loadingBtn.disabled = false;
            }
        }
    </script>
</body>

</html>
