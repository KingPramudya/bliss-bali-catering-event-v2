<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaketCatering;
use App\Models\Kategori;
use App\Models\ItemMenu;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class PaketCateringController extends Controller
{
    // Menampilkan daftar paket catering
    public function index()
    {
        $paket = PaketCatering::with(['kategori', 'itemMenu'])
            ->latest()
            ->paginate(10);

        return view('admin.paket.index', compact('paket'));
    }

    // Menampilkan formulir tambah paket
    public function create()
    {
        $kategori = Kategori::where('status', true)
            ->orderBy('nama_kategori')
            ->get();

        $itemMenu = ItemMenu::where('status', true)
            ->orderBy('nama_menu')
            ->get();

        return view('admin.paket.create', compact('kategori', 'itemMenu'));
    }

    // Menyimpan paket catering baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kategori_id' => 'required|exists:kategori,id',
            'nama_paket' => 'required|string|max:150|unique:paket_catering,nama_paket',
            'deskripsi_singkat' => 'nullable|string',
            'deskripsi' => 'nullable|string',
            'status' => 'required|boolean',

            'item_menu_ids' => 'nullable|array',
            'item_menu_ids.*' => [
                'integer',
                'distinct',
                Rule::exists('item_menu', 'id')->where('status', true),
            ],
        ]);

        $itemMenuIds = $validated['item_menu_ids'] ?? [];

        unset($validated['item_menu_ids']);

        DB::transaction(function () use ($validated, $itemMenuIds) {
            $paket = PaketCatering::create($validated);

            $paket->itemMenu()->sync($itemMenuIds);
        });

        return redirect()->route('admin.paket.index')
            ->with('success', 'Paket catering berhasil ditambahkan.');
    }

    // Detail paket belum digunakan
    public function show(string $id)
    {
        //
    }

    // Menampilkan formulir edit paket
    public function edit(PaketCatering $paket)
    {
        $kategori = Kategori::orderBy('nama_kategori')->get();

        $itemMenu = ItemMenu::where('status', true)
            ->orderBy('nama_menu')
            ->get();

        $paket->load('itemMenu');

        return view('admin.paket.edit', compact('paket', 'kategori', 'itemMenu'));
    }

    // Memperbarui paket catering
    public function update(Request $request, PaketCatering $paket)
    {
        $validated = $request->validate([
            'kategori_id' => 'required|exists:kategori,id',
            'nama_paket' => [
                'required',
                'string',
                'max:150',
                Rule::unique('paket_catering', 'nama_paket')
                    ->ignore($paket->id),
            ],
            'deskripsi_singkat' => 'nullable|string',
            'deskripsi' => 'nullable|string',
            'status' => 'required|boolean',

            'item_menu_ids' => 'nullable|array',
            'item_menu_ids.*' => [
                'integer',
                'distinct',
                Rule::exists('item_menu', 'id')->where('status', true),
            ],
        ]);

        $itemMenuIds = $validated['item_menu_ids'] ?? [];

        unset($validated['item_menu_ids']);

        DB::transaction(function () use ($paket, $validated, $itemMenuIds) {
            $paket->update($validated);

            $paket->itemMenu()->sync($itemMenuIds);
        });

        return redirect()->route('admin.paket.index')
            ->with('success', 'Paket catering berhasil diperbarui.');
    }

    // Menghapus paket catering
    public function destroy(PaketCatering $paket)
    {
        // Cegah penghapusan jika paket masih memiliki riwayat kunjungan
        if ($paket->kunjungan()->exists()) {
            return redirect()->route('admin.paket.index')
                ->with('error', 'Paket tidak dapat dihapus karena memiliki riwayat kunjungan.');
        }

        $paket->delete();

        return redirect()->route('admin.paket.index')
            ->with('success', 'Paket catering berhasil dihapus.');
    }
}
