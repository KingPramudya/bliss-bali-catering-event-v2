<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\PaketCatering;
use App\Models\ItemMenu;
use App\Models\JadwalAcara;
use App\Models\KunjunganWebsite;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik produk
        $jumlahKategori = Kategori::count();
        $jumlahPaket = PaketCatering::count();
        $jumlahMenu = ItemMenu::count();

        // Statistik kunjungan website
        $jumlahKunjungan = KunjunganWebsite::count();

        $kunjunganHariIni = KunjunganWebsite::whereDate(
            'waktu_kunjungan',
            today()
        )->count();

        // Jadwal acara yang masih akan dilaksanakan
        $jadwalMendatang = JadwalAcara::where('status', 'terjadwal')
            ->whereDate('tanggal_acara', '>=', today())
            ->orderBy('tanggal_acara')
            ->orderBy('waktu_acara')
            ->take(5)
            ->get();

        // Riwayat acara yang sudah selesai
        $jadwalSelesai = JadwalAcara::where('status', 'selesai')
            ->orderByDesc('tanggal_acara')
            ->orderByDesc('waktu_acara')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'jumlahKategori',
            'jumlahPaket',
            'jumlahMenu',
            'jumlahKunjungan',
            'kunjunganHariIni',
            'jadwalMendatang',
            'jadwalSelesai'
        ));
    }
}