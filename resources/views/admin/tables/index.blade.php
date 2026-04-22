@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-2xl font-bold">🪑 Manajemen Meja</h1>
    <a href="{{ route('admin.tables.create') }}" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition">
        + Tambah Meja
    </a>
</div>

@if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
        {{ session('error') }}
    </div>
@endif

<div class="overflow-x-auto">
    <table class="w-full border">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-2 border">No Meja</th>
                <th class="p-2 border">Kapasitas</th>
                <th class="p-2 border">Status</th>
                <th class="p-2 border">QR Code / Link</th>
                <th class="p-2 border">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tables as $table)
            <tr>
                <td class="p-2 border text-center font-bold">{{ $table->nomor_meja }}</td>
                <td class="p-2 border text-center">{{ $table->kapasitas }} orang</td>
                <td class="p-2 border text-center">
                    <span class="px-2 py-1 rounded text-xs {{ $table->status == 'available' ? 'bg-green-200 text-green-800' : 'bg-red-200 text-red-800' }}">
                        {{ $table->status == 'available' ? 'Tersedia' : 'Terisi' }}
                    </span>
                </td>
                <td class="p-2 border text-center">
                    @if($table->qr_token)
                        <div class="flex flex-col items-center">
                            <a href="{{ route('menu.table', $table->qr_token) }}" 
                               target="_blank"
                               class="bg-blue-500 text-white px-3 py-1 rounded text-sm hover:bg-blue-600 transition">
                                🔗 Link Pesan dari Meja Ini
                            </a>
                            <span class="text-xs text-gray-500 mt-1 break-all">
                                Token: {{ substr($table->qr_token, 0, 8) }}...
                            </span>
                        </div>
                    @else
                        <span class="text-gray-400">Token belum tersedia</span>
                        <form action="{{ route('admin.tables.regenerate-qr', $table) }}" method="POST" class="mt-2">
                            @csrf
                            <button type="submit" class="bg-green-500 text-white px-2 py-1 rounded text-xs hover:bg-green-600">
                                Generate QR
                            </button>
                        </form>
                    @endif
                </td>
                <td class="p-2 border text-center">
                    <a href="{{ route('admin.tables.edit', $table) }}" class="text-blue-600 hover:underline">Edit</a>
                    
                    <form action="{{ route('admin.tables.destroy', $table) }}" method="POST" class="inline ml-2">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline" onclick="return confirm('Yakin hapus meja {{ $table->nomor_meja }}?')">
                            Hapus
                        </button>
                    </form>
                    
                    @if($table->qr_token)
                        <form action="{{ route('admin.tables.regenerate-qr', $table) }}" method="POST" class="inline ml-2">
                            @csrf
                            <button type="submit" class="text-green-600 hover:underline">
                                Regenerate
                            </button>
                        </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@if(count($tables) == 0)
    <div class="text-center py-8 text-gray-400">
        Belum ada meja. Silakan tambah meja terlebih dahulu.
    </div>
@endif
@endsection