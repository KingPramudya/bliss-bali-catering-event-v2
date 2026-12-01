<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ItemMenu;
use Illuminate\Http\Request;

class ItemMenuController extends Controller
{
    // Menampilkan daftar item menu
    public function index()
    {
        $menu = ItemMenu::latest()->paginate(10);

        return view('admin.menu.index', compact('menu'));
    }

    // Menampilkan formulir tambah item menu
    public function create()
    {
        return view('admin.menu.create');
    }

    // Menyimpan item menu baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_menu' => 'required|string|max:150',
            'deskripsi' => 'nullable|string',
            'status' => 'required|boolean',
        ]);

        ItemMenu::create($validated);

        return redirect()->route('admin.menu.index')
            ->with('success', 'Item menu berhasil ditambahkan.');
    }

    // Detail item menu belum digunakan
    public function show(string $id)
    {
        //
    }

    // Menampilkan formulir edit item menu
    public function edit(ItemMenu $menu)
    {
        return view('admin.menu.edit', compact('menu'));
    }

    // Memperbarui item menu
    public function update(Request $request, ItemMenu $menu)
    {
        $validated = $request->validate([
            'nama_menu' => 'required|string|max:150',
            'deskripsi' => 'nullable|string',
            'status' => 'required|boolean',
        ]);

        $menu->update($validated);

        return redirect()->route('admin.menu.index')
            ->with('success', 'Item menu berhasil diperbarui.');
    }

    // Menghapus item menu
    public function destroy(ItemMenu $menu)
    {
        // Periksa apakah item menu masih digunakan paket catering
        if ($menu->paketCatering()->exists()) {
            return redirect()->route('admin.menu.index')
                ->with('error', 'Item menu tidak dapat dihapus karena masih digunakan oleh paket catering.');
        }

        $menu->delete();

        return redirect()->route('admin.menu.index')
            ->with('success', 'Item menu berhasil dihapus.');
    }
}
