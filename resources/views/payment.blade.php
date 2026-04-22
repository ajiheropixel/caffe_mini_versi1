<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>CaffeMini - Pembayaran</title>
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
    <div class="container mx-auto px-4 py-6 max-w-2xl">
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <!-- Header -->
            <div class="bg-brown text-white p-4">
                <h1 class="text-2xl font-bold">💰 Pembayaran</h1>
                <p>Kode Pesanan: <strong>{{ $pesanan->kode_pesanan }}</strong></p>
            </div>

            <!-- Detail Pesanan -->
            <div class="p-6">
                <h2 class="font-bold text-lg mb-3">📋 Detail Pesanan</h2>
                <div class="border rounded-lg overflow-hidden mb-6">
                    <table class="w-full">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="p-2 text-left">Menu</th>
                                <th class="p-2 text-center">Qty</th>
                                <th class="p-2 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pesanan->details as $detail)
                                <tr class="border-t">
                                    <td class="p-2">{{ $detail->menu->nama }}</td>
                                    <td class="p-2 text-center">{{ $detail->jumlah }}</td>
                                    <td class="p-2 text-right">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-gray-50 border-t">
                            <tr>
                                <td colspan="2" class="p-2 font-bold text-right">Total:</td>
                                <td class="p-2 font-bold text-right text-brown">Rp
                                    {{ number_format($pesanan->total, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- Form Pembayaran -->
                <form action="{{ route('payment.process') }}" method="POST">
                    @csrf
                    <input type="hidden" name="kode" value="{{ $pesanan->kode_pesanan }}">

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium mb-2">Metode Pembayaran</label>
                            <select name="metode" required class="w-full border rounded-lg p-3">
                                <option value="tunai">💵 Tunai</option>
                                <option value="qris">📱 QRIS</option>
                                <option value="debit">💳 Kartu Debit</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-2">Jumlah Bayar</label>
                            <input type="number" name="jumlah_bayar" id="jumlah_bayar" required
                                class="w-full border rounded-lg p-3 text-lg font-bold"
                                placeholder="Masukkan nominal pembayaran">
                        </div>

                        <div id="kembalian_info" class="hidden p-3 bg-green-100 rounded-lg">
                            <span class="text-green-800">Kembalian: Rp <span id="kembalian_text">0</span></span>
                        </div>

                        @if (session('error'))
                            <div class="p-3 bg-red-100 text-red-700 rounded-lg">
                                {{ session('error') }}
                            </div>
                        @endif

                        <button type="submit"
                            class="w-full bg-green-600 text-white p-3 rounded-lg font-bold hover:bg-green-700 transition">
                            ✅ Bayar Sekarang
                        </button>
                    </div>
                </form>

                <div class="mt-4 text-center">
                    <a href="/" class="text-blue-600 hover:underline">← Kembali ke Menu</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        const total = {{ $pesanan->total }};
        const jumlahBayar = document.getElementById('jumlah_bayar');
        const kembalianInfo = document.getElementById('kembalian_info');
        const kembalianText = document.getElementById('kembalian_text');

        jumlahBayar.addEventListener('input', function() {
            let bayar = parseInt(this.value) || 0;
            if (bayar >= total) {
                let kembali = bayar - total;
                kembalianText.innerText = kembali.toLocaleString('id-ID');
                kembalianInfo.classList.remove('hidden');
            } else {
                kembalianInfo.classList.add('hidden');
            }
        });
    </script>
</body>

</html>
