@extends('layouts.admin')

@section('content')
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">➕ Tambah Meja Baru</h1>
        <a href="{{ route('admin.tables.index') }}"
            class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 transition">
            ← Kembali
        </a>
    </div>

    <form action="{{ route('admin.tables.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Nomor Meja</label>
            <input type="text" name="nomor_meja" value="{{ old('nomor_meja') }}"
                class="w-full border rounded-lg p-2 @error('nomor_meja') border-red-500 @enderror"
                placeholder="Contoh: Meja 1, Meja VIP, Meja 5A" required>
            @error('nomor_meja')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Kapasitas (orang)</label>
            <input type="number" name="kapasitas" value="{{ old('kapasitas', 4) }}"
                class="w-full border rounded-lg p-2 @error('kapasitas') border-red-500 @enderror" min="1" required>
            @error('kapasitas')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700 transition">
            💾 Simpan Meja
        </button>
    </form>
@endsection
