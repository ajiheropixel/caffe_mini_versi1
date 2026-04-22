@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-2xl font-bold">✏️ Edit Menu: {{ $menu->nama }}</h1>
    <a href="{{ route('admin.menu.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 transition">
        ← Kembali
    </a>
</div>

<form action="{{ route('admin.menu.update', $menu) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    
    <div class="mb-4">
        <label class="block text-gray-700 font-bold mb-2">Nama Menu</label>
        <input type="text" name="nama" value="{{ old('nama', $menu->nama) }}" 
               class="w-full border rounded-lg p-2 @error('nama') border-red-500 @enderror"
               required>
        @error('nama')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>
    
    <div class="mb-4">
        <label class="block text-gray-700 font-bold mb-2">Kategori</label>
        <select name="kategori" class="w-full border rounded-lg p-2" required>
            <option value="Kopi" {{ $menu->kategori == 'Kopi' ? 'selected' : '' }}>☕ Kopi</option>
            <option value="Non Kopi" {{ $menu->kategori == 'Non Kopi' ? 'selected' : '' }}>🥤 Non Kopi</option>
            <option value="Makanan" {{ $menu->kategori == 'Makanan' ? 'selected' : '' }}>🍔 Makanan</option>
            <option value="Minuman" {{ $menu->kategori == 'Minuman' ? 'selected' : '' }}>🧃 Minuman</option>
        </select>
    </div>
    
    <div class="mb-4">
        <label class="block text-gray-700 font-bold mb-2">Harga (Rp)</label>
        <input type="number" name="harga" value="{{ old('harga', $menu->harga) }}" 
               class="w-full border rounded-lg p-2 @error('harga') border-red-500 @enderror"
               required>
        @error('harga')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>
    
    <div class="mb-4">
        <label class="block text-gray-700 font-bold mb-2">Gambar Saat Ini</label>
        @if($menu->image)
            <div class="mb-2">
                <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->nama }}" 
                     class="w-32 h-32 object-cover rounded-lg border">
            </div>
        @else
            <p class="text-gray-400">Belum ada gambar</p>
        @endif
    </div>
    
    <div class="mb-4">
        <label class="block text-gray-700 font-bold mb-2">Ganti Gambar</label>
        <input type="file" name="image" accept="image/*" 
               class="w-full border rounded-lg p-2 @error('image') border-red-500 @enderror">
        <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ingin mengganti gambar</p>
        @error('image')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>
    
    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 transition">
        🔄 Update Menu
    </button>
</form>
@endsection