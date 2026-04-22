@extends('layouts.admin')

@section('content')
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">✏️ Edit Menu: {{ $menu->nama }}</h1>
        <a href="{{ route('admin.menu.index') }}"
            class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 transition">
            ← Kembali
        </a>
    </div>

    <form action="{{ route('admin.menu.update', $menu) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Nama Menu</label>
            <input type="text" name="nama" value="{{ old('nama', $menu->nama) }}" class="w-full border rounded-lg p-2"
                required>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Kategori</label>
            <select name="kategori" class="w-full border rounded-lg p-2" required>
                <option value="Kopi" {{ $menu->kategori == 'Kopi' ? 'selected' : '' }}>Kopi</option>
                <option value="Non Kopi" {{ $menu->kategori == 'Non Kopi' ? 'selected' : '' }}>Non Kopi</option>
                <option value="Makanan" {{ $menu->kategori == 'Makanan' ? 'selected' : '' }}>Makanan</option>
                <option value="Minuman" {{ $menu->kategori == 'Minuman' ? 'selected' : '' }}>Minuman</option>
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Harga (Rp)</label>
            <input type="number" name="harga" value="{{ old('harga', $menu->harga) }}"
                class="w-full border rounded-lg p-2" required>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 transition">
            🔄 Update Menu
        </button>
    </form>
@endsection
