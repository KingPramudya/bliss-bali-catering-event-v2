<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\PaketCatering;
use App\Models\KomentarPelanggan;

class HomeController extends Controller
{
    /**
     * Halaman Beranda Customer
     */
    public function index()
    {
        // Mengambil maksimal 3 paket catering unggulan
        $paketUnggulan = PaketCatering::with([
                'kategori',
                'itemMenu'
            ])
            ->where('status', true)
            ->whereHas('kategori', function ($query) {
                $query->where('status', true);
            })
            ->latest()
            ->take(3)
            ->get();

        // Mengambil maksimal 3 komentar pelanggan aktif
        $komentarPelanggan = KomentarPelanggan::where('status', true)
            ->latest()
            ->take(3)
            ->get();

        return view('customer.beranda', compact(
            'paketUnggulan',
            'komentarPelanggan'
        ));
    }

    /**
     * Halaman Katalog Catering
     */
    public function katalog()
    {
        // Mengambil seluruh paket catering yang aktif
        $paketCatering = PaketCatering::with([
                'kategori',
                'itemMenu'
            ])
            ->where('status', true)
            ->whereHas('kategori', function ($query) {
                $query->where('status', true);
            })
            ->latest()
            ->get();

        return view('customer.katalog.index', compact(
            'paketCatering'
        ));
    }

    /**
     * Halaman Detail Paket Catering
     */
    public function detail(PaketCatering $paket)
    {
        // Memastikan paket dan kategorinya aktif
        abort_unless(
            $paket->status &&
            $paket->kategori &&
            $paket->kategori->status,
            404
        );

        // Mengambil relasi kategori dan isi menu
        $paket->load([
            'kategori',
            'itemMenu'
        ]);

        return view('customer.katalog.detail', compact(
            'paket'
        ));
    }
}
