@extends('layouts.admin')

@section('content')
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">➕ Tambah Menu Baru</h1>
        <a href="{{ route('admin.menu.index') }}"
            class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 transition">
            ← Kembali
        </a>
    </div>

    <form action="{{ route('admin.menu.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Nama Menu</label>
            <input type="text" name="nama" value="{{ old('nama') }}"
                class="w-full border rounded-lg p-2 @error('nama') border-red-500 @enderror" required>
            @error('nama')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Kategori</label>
            <select name="kategori" class="w-full border rounded-lg p-2" required>
                <option value="Kopi">☕ Kopi</option>
                <option value="Non Kopi">🥤 Non Kopi</option>
                <option value="Makanan">🍔 Makanan</option>
                <option value="Minuman">🧃 Minuman</option>
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Harga (Rp)</label>
            <input type="number" name="harga" value="{{ old('harga') }}"
                class="w-full border rounded-lg p-2 @error('harga') border-red-500 @enderror" required>
            @error('harga')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Gambar Menu</label>
            <input type="file" name="image" accept="image/*"
                class="w-full border rounded-lg p-2 @error('image') border-red-500 @enderror">
            <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG, GIF. Max 2MB</p>
            @error('image')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700 transition">
            💾 Simpan Menu
        </button>
    </form>
@endsection
