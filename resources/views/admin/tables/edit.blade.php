@extends('layouts.admin')

@section('content')
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">✏️ Edit Meja: {{ $table->nomor_meja }}</h1>
        <a href="{{ route('admin.tables.index') }}"
            class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 transition">
            ← Kembali
        </a>
    </div>

    <form action="{{ route('admin.tables.update', $table) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Nomor Meja</label>
            <input type="text" name="nomor_meja" value="{{ old('nomor_meja', $table->nomor_meja) }}"
                class="w-full border rounded-lg p-2 @error('nomor_meja') border-red-500 @enderror" required>
            @error('nomor_meja')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Kapasitas (orang)</label>
            <input type="number" name="kapasitas" value="{{ old('kapasitas', $table->kapasitas) }}"
                class="w-full border rounded-lg p-2 @error('kapasitas') border-red-500 @enderror" min="1" required>
            @error('kapasitas')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Status</label>
            <select name="status" class="w-full border rounded-lg p-2" required>
                <option value="available" {{ $table->status == 'available' ? 'selected' : '' }}>🟢 Tersedia</option>
                <option value="occupied" {{ $table->status == 'occupied' ? 'selected' : '' }}>🔴 Terisi</option>
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">QR Token</label>
            <input type="text" value="{{ $table->qr_token ?? 'Belum ada token' }}"
                class="w-full border rounded-lg p-2 bg-gray-100" readonly>
            <p class="text-xs text-gray-500 mt-1">Token otomatis dibuat saat menambah meja</p>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 transition">
            🔄 Update Meja
        </button>
    </form>
@endsection
