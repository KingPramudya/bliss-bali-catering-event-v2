<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JadwalAcara;
use Illuminate\Http\Request;

class JadwalAcaraController extends Controller
{
    // Pengelolaan jadwal dilakukan langsung dari Dashboard.
    public function index()
    {
        return redirect()->route('admin.dashboard');
    }

    public function create()
    {
        return redirect()->route('admin.dashboard');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_acara' => 'required|string|max:150',
            'tanggal_acara' => 'required|date|after_or_equal:today',
            'waktu_acara' => 'nullable|date_format:H:i',
            'lokasi' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
            'status' => 'required|in:terjadwal,selesai,dibatalkan',
        ]);

        JadwalAcara::create($validated);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Jadwal acara berhasil ditambahkan.');
    }

    public function show(JadwalAcara $jadwal)
    {
        return redirect()->route('admin.dashboard');
    }

    public function edit(JadwalAcara $jadwal)
    {
        return redirect()->route('admin.dashboard');
    }

    public function update(Request $request, JadwalAcara $jadwal)
    {
        $validated = $request->validate([
            'nama_acara' => 'required|string|max:150',
            'tanggal_acara' => 'required|date|after_or_equal:today',
            'waktu_acara' => 'nullable|date_format:H:i',
            'lokasi' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
            'status' => 'required|in:terjadwal,selesai,dibatalkan',
        ]);

        $jadwal->update($validated);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Jadwal acara berhasil diperbarui.');
    }

    // Menandai acara selesai tanpa menghapus record dari database.
    public function selesai(JadwalAcara $jadwal)
    {
        if ($jadwal->status !== 'terjadwal') {
            return redirect()->route('admin.dashboard')
                ->with('info', 'Jadwal ini tidak lagi berstatus terjadwal.');
        }

        $jadwal->update(['status' => 'selesai']);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Acara berhasil ditandai selesai. Data tetap tersimpan.');
    }
}
