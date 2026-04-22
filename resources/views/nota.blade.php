<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CaffeMini - Nota</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <style>
        /* Style untuk tampilan web */
        body {
            background: #f3f4f6;
        }

        /* Style khusus untuk print thermal 58mm */
        @media print {
            body * {
                visibility: hidden;
            }

            #nota,
            #nota * {
                visibility: visible;
            }

            #nota {
                position: absolute;
                left: 0;
                top: 0;
                width: 58mm;
                margin: 0;
                padding: 3mm;
                font-family: 'Courier New', monospace;
                font-size: 10pt;
            }

            .no-print {
                display: none !important;
            }

            button {
                display: none;
            }
        }

        /* Style nota */
        .nota-paper {
            width: 58mm;
            margin: 0 auto;
            background: white;
            font-family: 'Courier New', monospace;
            font-size: 11px;
            padding: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body>
    <div class="container mx-auto px-4 py-6 max-w-md">
        <!-- Tombol Aksi -->
        <div class="flex gap-3 mb-4 no-print">
            <button onclick="downloadNota()"
                class="flex-1 bg-blue-600 text-white p-3 rounded-lg font-bold hover:bg-blue-700">
                📥 Download PNG
            </button>
            <button onclick="window.print()"
                class="flex-1 bg-green-600 text-white p-3 rounded-lg font-bold hover:bg-green-700">
                🖨️ Print Nota
            </button>
            <a href="/"
                class="flex-1 bg-gray-600 text-white p-3 rounded-lg font-bold text-center hover:bg-gray-700">
                🏠 Home
            </a>
        </div>

        <!-- Nota / Struk -->
        <div id="nota" class="nota-paper">
            <div style="text-align: center; border-bottom: 1px dashed #000; padding-bottom: 5px; margin-bottom: 5px;">
                <h2 style="margin: 0; font-size: 16px;">☕ CAFFEMINI</h2>
                <p style="margin: 2px 0; font-size: 9px;">Jl. Kopi No. 123, Kota Caffe</p>
                <p style="margin: 2px 0; font-size: 9px;">Telp: 0812-3456-7890</p>
            </div>

            <div style="margin-bottom: 8px;">
                <div style="display: flex; justify-content: space-between;">
                    <span>Kode Pesanan</span>
                    <span><strong>{{ $pesanan->kode_pesanan }}</strong></span>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span>Tanggal</span>
                    <span>{{ $pesanan->created_at->format('d/m/Y H:i') }}</span>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span>Tipe</span>
                    <span>{{ $pesanan->tipe == 'dine_in' ? 'Dine In' : 'Take Away' }}</span>
                </div>
                @if ($pesanan->meja)
                    <div style="display: flex; justify-content: space-between;">
                        <span>Meja</span>
                        <span>{{ $pesanan->meja }}</span>
                    </div>
                @endif
                <div style="display: flex; justify-content: space-between;">
                    <span>Kasir</span>
                    <span>Online System</span>
                </div>
            </div>

            <div style="border-top: 1px dashed #000; border-bottom: 1px dashed #000; padding: 5px 0; margin: 5px 0;">
                <table style="width: 100%; font-size: 10px;">
                    <thead>
                        <tr>
                            <th style="text-align: left;">Item</th>
                            <th style="text-align: center;">Qty</th>
                            <th style="text-align: right;">Harga</th>
                            <th style="text-align: right;">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pesanan->details as $detail)
                            <tr>
                                <td style="text-align: left;">{{ $detail->menu->nama }}</td>
                                <td style="text-align: center;">{{ $detail->jumlah }}</td>
                                <td style="text-align: right;">{{ number_format($detail->menu->harga, 0, ',', '.') }}
                                </td>
                                <td style="text-align: right;">{{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="margin-bottom: 8px;">
                <div style="display: flex; justify-content: space-between;">
                    <span><strong>TOTAL</strong></span>
                    <span><strong>Rp {{ number_format($pesanan->total, 0, ',', '.') }}</strong></span>
                </div>
                @if ($pesanan->pembayaran)
                    <div style="display: flex; justify-content: space-between;">
                        <span>Metode Bayar</span>
                        <span>{{ strtoupper($pesanan->pembayaran->metode) }}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span>Jumlah Bayar</span>
                        <span>Rp {{ number_format($pesanan->pembayaran->jumlah_bayar, 0, ',', '.') }}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span>Kembalian</span>
                        <span>Rp {{ number_format($pesanan->pembayaran->kembalian, 0, ',', '.') }}</span>
                    </div>
                @endif
            </div>

            <div style="text-align: center; border-top: 1px dashed #000; padding-top: 5px; margin-top: 5px;">
                <p style="margin: 2px 0;">Terima kasih telah berkunjung!</p>
                <p style="margin: 2px 0; font-size: 8px;">Nota ini sebagai bukti pembayaran sah</p>
                <p style="margin: 2px 0; font-size: 8px;">Simpan nota untuk garansi</p>
            </div>
        </div>
    </div>

    <script>
        async function downloadNota() {
            const element = document.getElementById('nota');
            const button = event.target;

            button.textContent = '⏳ Memproses...';
            button.disabled = true;

            try {
                const canvas = await html2canvas(element, {
                    scale: 3,
                    backgroundColor: '#ffffff',
                    logging: false
                });

                const link = document.createElement('a');
                link.download = 'nota_{{ $pesanan->kode_pesanan }}.png';
                link.href = canvas.toDataURL('image/png');
                link.click();
            } catch (error) {
                alert('Gagal download gambar: ' + error.message);
            } finally {
                button.textContent = '📥 Download PNG';
                button.disabled = false;
            }
        }
    </script>
</body>

</html>
