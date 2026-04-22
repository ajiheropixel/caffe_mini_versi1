<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        $menus = Menu::orderBy('kategori')->orderBy('nama')->get();
        return view('admin.menu.index', compact('menus'));
    }

    public function create()
    {
        return view('admin.menu.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'kategori' => 'required|string',
            'harga' => 'required|numeric|min:0'
        ]);

        Menu::create($request->all());

        return redirect()->route('admin.menu.index')
            ->with('success', 'Menu "' . $request->nama . '" berhasil ditambahkan!');
    }

    public function edit(Menu $menu)
    {
        return view('admin.menu.edit', compact('menu'));
    }

    public function update(Request $request, Menu $menu)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'kategori' => 'required|string',
            'harga' => 'required|numeric|min:0'
        ]);

        $menu->update($request->all());

        return redirect()->route('admin.menu.index')
            ->with('success', 'Menu "' . $menu->nama . '" berhasil diupdate!');
    }

    public function destroy(Menu $menu)
    {
        $nama = $menu->nama;
        $menu->delete();

        return redirect()->route('admin.menu.index')
            ->with('success', 'Menu "' . $nama . '" berhasil dihapus!');
    }
    public function show(Menu $menu)
{
    // Optional: untuk detail menu
    return view('admin.menu.show', compact('menu'));
}
}