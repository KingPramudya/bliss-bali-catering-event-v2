<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DokumentasiKegiatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DokumentasiKegiatanController extends Controller
{
    // Menampilkan daftar dokumentasi kegiatan
    public function index()
    {
        $dokumentasi = DokumentasiKegiatan::latest()
            ->paginate(10);

        return view('admin.dokumentasi.index', compact('dokumentasi'));
    }

    // Menampilkan formulir tambah dokumentasi
    public function create()
    {
        return view('admin.dokumentasi.create');
    }

    // Menyimpan dokumentasi kegiatan baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:150',
            'deskripsi' => 'nullable|string',
            'foto' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'tanggal_kegiatan' => 'nullable|date',
            'status' => 'required|boolean',
        ]);

        // Menyimpan foto ke storage
        $validated['foto'] = $request->file('foto')
            ->store('dokumentasi', 'public');

        DokumentasiKegiatan::create($validated);

        return redirect()->route('admin.dokumentasi.index')
            ->with('success', 'Dokumentasi kegiatan berhasil ditambahkan.');
    }

    // Detail dokumentasi belum digunakan
    public function show(string $id)
    {
        //
    }

    // Menampilkan formulir edit dokumentasi
    public function edit(DokumentasiKegiatan $dokumentasi)
    {
        return view('admin.dokumentasi.edit', compact('dokumentasi'));
    }

    // Memperbarui dokumentasi kegiatan
    public function update(Request $request, DokumentasiKegiatan $dokumentasi)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:150',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'tanggal_kegiatan' => 'nullable|date',
            'status' => 'required|boolean',
        ]);

        // Mengganti foto jika admin mengunggah foto baru
        if ($request->hasFile('foto')) {

            // Simpan foto baru
            $fotoBaru = $request->file('foto')
                ->store('dokumentasi', 'public');

            // Hapus foto lama
            if ($dokumentasi->foto) {
                Storage::disk('public')->delete($dokumentasi->foto);
            }

            $validated['foto'] = $fotoBaru;
        }

        $dokumentasi->update($validated);

        return redirect()->route('admin.dokumentasi.index')
            ->with('success', 'Dokumentasi kegiatan berhasil diperbarui.');
    }

    // Menghapus dokumentasi kegiatan
    public function destroy(DokumentasiKegiatan $dokumentasi)
    {
        // Hapus file foto dari storage
        if ($dokumentasi->foto) {
            Storage::disk('public')->delete($dokumentasi->foto);
        }

        $dokumentasi->delete();

        return redirect()->route('admin.dokumentasi.index')
            ->with('success', 'Dokumentasi kegiatan berhasil dihapus.');
    }
}
