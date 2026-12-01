<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\PaketCatering;
use Barryvdh\DomPDF\Facade\Pdf;

class BookingPdfController extends Controller
{
    public function unduh()
    {
        $booking = session()->get('booking');
        $keranjang = session()->get('keranjang', []);

        // Pastikan data booking dan keranjang tersedia.
        if (empty($booking) || empty($keranjang)) {
            return redirect()
                ->route('customer.keranjang')
                ->with('error', 'Data booking tidak ditemukan. Silakan lengkapi formulir booking terlebih dahulu.');
        }

        $paketIds = array_keys($keranjang);

        // Ambil data paket dari database.
        $paketCatering = PaketCatering::with([
                'kategori',
                'itemMenu'
            ])
            ->whereIn('id', $paketIds)
            ->where('status', true)
            ->whereHas('kategori', function ($query) {
                $query->where('status', true);
            })
            ->get();

        if ($paketCatering->isEmpty()) {
            return redirect()
                ->route('customer.keranjang')
                ->with('error', 'Paket catering sudah tidak tersedia.');
        }

        // Buat dokumen PDF.
        $pdf = Pdf::loadView('customer.booking.pdf', [
            'booking' => $booking,
            'keranjang' => $keranjang,
            'paketCatering' => $paketCatering,
        ]);

        $pdf->setPaper('A4', 'portrait');

        return $pdf->download('Ringkasan-Booking-Bliss-Bali.pdf');
    }
}
