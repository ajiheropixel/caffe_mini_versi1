@extends('layouts.admin')

@section('content')
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">🍽️ Manajemen Menu</h1>
        <a href="{{ route('admin.menu.create') }}"
            class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition">
            + Tambah Menu
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full border">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-2 border">Gambar</th>
                    <th class="p-2 border">ID</th>
                    <th class="p-2 border">Nama Menu</th>
                    <th class="p-2 border">Kategori</th>
                    <th class="p-2 border">Harga</th>
                    <th class="p-2 border">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($menus as $menu)
                    <tr>
                        <td class="p-2 border text-center">
                            @if ($menu->image)
                                <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->nama }}"
                                    class="w-12 h-12 object-cover rounded mx-auto">
                            @else
                                <div
                                    class="w-12 h-12 bg-gray-200 rounded mx-auto flex items-center justify-center text-gray-400">
                                    🖼️
                                </div>
                            @endif
                        </td>
                        <td class="p-2 border text-center">{{ $menu->id }}</td>
                        <td class="p-2 border">{{ $menu->nama }}</td>
                        <td class="p-2 border">{{ $menu->kategori }}</td>
                        <td class="p-2 border text-right">Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
                        <td class="p-2 border text-center">
                            <a href="{{ route('admin.menu.edit', $menu) }}" class="text-blue-600 hover:underline">Edit</a>
                            <form action="{{ route('admin.menu.destroy', $menu) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 ml-2 hover:underline"
                                    onclick="return confirm('Yakin hapus {{ $menu->nama }}?')">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
