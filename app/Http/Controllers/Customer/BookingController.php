<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\PaketCatering;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        $keranjang = session()->get('keranjang', []);

        if (empty($keranjang)) {
            return redirect()
                ->route('customer.keranjang')
                ->with('error', 'Keranjang masih kosong. Silakan pilih paket catering terlebih dahulu.');
        }

        $paketIds = array_keys($keranjang);

        $paketCatering = PaketCatering::with(['kategori', 'itemMenu'])
            ->whereIn('id', $paketIds)
            ->where('status', true)
            ->whereHas('kategori', function ($query) {
                $query->where('status', true);
            })
            ->get();

        if ($paketCatering->isEmpty()) {
            return redirect()
                ->route('customer.keranjang')
                ->with('error', 'Paket dalam keranjang sudah tidak tersedia.');
        }

        return view('customer.booking.index', compact(
            'keranjang',
            'paketCatering'
        ));
    }

    public function simpan(Request $request)
    {
        $keranjang = session()->get('keranjang', []);

        if (empty($keranjang)) {
            return redirect()->route('customer.keranjang');
        }

        $data = $request->validate([
            'nama_pelanggan' => ['required', 'string', 'max:100'],
            'nomor_whatsapp' => ['required', 'string', 'max:20'],
            'jenis_acara' => ['required', 'string', 'max:100'],
            'tanggal_acara' => ['required', 'date', 'after_or_equal:today'],
            'waktu_acara' => ['required', 'date_format:H:i'],
            'jumlah_tamu' => ['required', 'integer', 'min:1'],
            'lokasi_acara' => ['required', 'string', 'max:255'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ], [
            'nama_pelanggan.required' => 'Nama pelanggan wajib diisi.',
            'nomor_whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'jenis_acara.required' => 'Jenis acara wajib dipilih.',
            'tanggal_acara.after_or_equal' => 'Tanggal acara tidak boleh sebelum hari ini.',
            'jumlah_tamu.min' => 'Jumlah tamu minimal 1 orang.',
            'lokasi_acara.required' => 'Lokasi acara wajib diisi.',
        ]);

        session()->put('booking', $data);

        return redirect()->route('customer.booking.ringkasan');
    }

    public function ringkasan()
    {
        $booking = session()->get('booking');
        $keranjang = session()->get('keranjang', []);

        if (empty($booking) || empty($keranjang)) {
            return redirect()
                ->route('customer.keranjang')
                ->with('error', 'Silakan lengkapi formulir booking terlebih dahulu.');
        }

        $paketIds = array_keys($keranjang);

        $paketCatering = PaketCatering::with(['kategori', 'itemMenu'])
            ->whereIn('id', $paketIds)
            ->where('status', true)
            ->whereHas('kategori', function ($query) {
                $query->where('status', true);
            })
            ->get();

        if ($paketCatering->isEmpty()) {
            return redirect()
                ->route('customer.keranjang')
                ->with('error', 'Paket dalam keranjang sudah tidak tersedia.');
        }

        return view('customer.booking.ringkasan', compact(
            'booking',
            'keranjang',
            'paketCatering'
        ));
    }

    public function selesai()
    {
        // Hapus data booking dan keranjang dari session.
        session()->forget([
            'booking',
            'keranjang',
        ]);

        return redirect()
            ->route('customer.home')
            ->with('success', 'Terima kasih! Pengajuan booking Anda telah selesai. Silakan menunggu konfirmasi dari tim Bliss Bali Catering & Event.');
    }
}
