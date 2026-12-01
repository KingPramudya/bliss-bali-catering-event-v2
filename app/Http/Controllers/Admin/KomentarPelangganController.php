<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KomentarPelanggan;
use Illuminate\Http\Request;

class KomentarPelangganController extends Controller
{
    public function index()
    {
        $komentar = KomentarPelanggan::latest()->paginate(10);

        return view('admin.komentar.index', compact('komentar'));
    }

    public function create()
    {
        return view('admin.komentar.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pelanggan' => 'required|string|max:150',
            'isi_komentar' => 'required|string',
            'status' => 'required|boolean',
        ]);

        KomentarPelanggan::create($validated);

        return redirect()->route('admin.komentar.index')
            ->with('success', 'Komentar pelanggan berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(KomentarPelanggan $komentar)
    {
        return view('admin.komentar.edit', compact('komentar'));
    }

    public function update(Request $request, KomentarPelanggan $komentar)
    {
        $validated = $request->validate([
            'nama_pelanggan' => 'required|string|max:150',
            'isi_komentar' => 'required|string',
            'status' => 'required|boolean',
        ]);

        $komentar->update($validated);

        return redirect()->route('admin.komentar.index')
            ->with('success', 'Komentar pelanggan berhasil diperbarui.');
    }

    public function destroy(KomentarPelanggan $komentar)
    {
        $komentar->delete();

        return redirect()->route('admin.komentar.index')
            ->with('success', 'Komentar pelanggan berhasil dihapus.');
    }
}
