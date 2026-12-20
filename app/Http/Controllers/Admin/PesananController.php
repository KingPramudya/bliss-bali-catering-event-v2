<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DetailPesanan;
use App\Models\Pesanan;
use App\Models\PaketCatering;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Barryvdh\DomPDF\Facade\Pdf;

class PesananController extends Controller
{
    /**
     * Menampilkan daftar pesanan dan statistik.
     */
    public function index()
    {
        $pesanan = Pesanan::with('detailPesanan')
            ->latest()
            ->paginate(10);

        $totalPesanan = Pesanan::count();

        $menungguKonfirmasi = Pesanan::where(
            'status',
            'menunggu_konfirmasi'
        )->count();

        $dikonfirmasi = Pesanan::where(
            'status',
            'dikonfirmasi'
        )->count();

        return view('admin.pesanan.index', compact(
            'pesanan',
            'totalPesanan',
            'menungguKonfirmasi',
            'dikonfirmasi'
        ));
    }

    /**
     * Menampilkan formulir tambah pesanan.
     */
    public function create()
    {
        $paket = PaketCatering::where('status', true)
            ->orderBy('nama_paket')
            ->get();

        return view('admin.pesanan.create', compact('paket'));
    }

    /**
     * Menyimpan pesanan baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pelanggan' => ['required', 'string', 'max:255'],
            'no_whatsapp' => ['required', 'string', 'max:20'],
            'jenis_acara' => ['required', 'string', 'max:255'],
            'tanggal_acara' => ['required', 'date'],
            'waktu_acara' => ['nullable', 'date_format:H:i'],
            'jumlah_tamu' => ['required', 'integer', 'min:1'],
            'lokasi_acara' => ['required', 'string'],
            'catatan' => ['nullable', 'string'],
            'total_harga' => ['required', 'integer', 'min:0'],
            'paket' => ['required', 'array', 'min:1'],
            'paket.*.paket_catering_id' => [
                'required',
                'integer',
                'distinct',
                'exists:paket_catering,id',
            ],
            'paket.*.jumlah' => ['required', 'integer', 'min:1'],
        ]);

        DB::transaction(function () use ($validated) {

            $pesanan = Pesanan::create([
                'user_id' => Auth::id(),
                'nama_pelanggan' => $validated['nama_pelanggan'],
                'no_whatsapp' => $validated['no_whatsapp'],
                'jenis_acara' => $validated['jenis_acara'],
                'tanggal_acara' => $validated['tanggal_acara'],
                'waktu_acara' => $validated['waktu_acara'] ?? null,
                'jumlah_tamu' => $validated['jumlah_tamu'],
                'lokasi_acara' => $validated['lokasi_acara'],
                'catatan' => $validated['catatan'] ?? null,
                'total_harga' => $validated['total_harga'],
                'status' => 'menunggu_konfirmasi',
            ]);

            $kodePesanan = 'BB-' .
                $pesanan->created_at->format('Ymd') . '-' .
                str_pad($pesanan->id, 4, '0', STR_PAD_LEFT);

            $pesanan->update([
                'kode_pesanan' => $kodePesanan,
            ]);

            foreach ($validated['paket'] as $item) {

                $paket = PaketCatering::findOrFail(
                    $item['paket_catering_id']
                );

                DetailPesanan::create([
                    'pesanan_id' => $pesanan->id,
                    'paket_catering_id' => $paket->id,
                    'nama_paket' => $paket->nama_paket,
                    'jumlah' => $item['jumlah'],
                ]);
            }
        });

        return redirect()
            ->route('admin.pesanan.index')
            ->with('success', 'Pesanan berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail pesanan.
     */
    public function show(Pesanan $pesanan)
    {
        $pesanan->load('detailPesanan');

        return view('admin.pesanan.show', compact('pesanan'));
    }

    /**
     * Mengonfirmasi pesanan yang masih menunggu.
     */
    public function konfirmasi(Pesanan $pesanan)
    {
        if ($pesanan->status !== 'menunggu_konfirmasi') {
            return redirect()
                ->route('admin.pesanan.index')
                ->with(
                    'error',
                    'Pesanan ini tidak dapat dikonfirmasi karena statusnya sudah berubah.'
                );
        }

        $pesanan->update([
            'status' => 'dikonfirmasi',
        ]);

        return redirect()
            ->route('admin.pesanan.index')
            ->with(
                'success',
                'Pesanan ' . $pesanan->kode_pesanan . ' berhasil dikonfirmasi.'
            );
    }

    /**
     * Menghasilkan dan mengunduh PDF pesanan.
     */
    public function pdf(Pesanan $pesanan)
    {
        $pesanan->load('detailPesanan');

        $pdf = Pdf::loadView('admin.pesanan.pdf', [
            'pesanan' => $pesanan,
        ])->setPaper('a4', 'portrait');

        $namaFile = 'Pesanan-' . $pesanan->kode_pesanan . '.pdf';

        return $pdf->download($namaFile);
    }

    /**
     * Menampilkan formulir edit pesanan.
     */
    public function edit(Pesanan $pesanan)
    {
        $pesanan->load('detailPesanan');

        $paket = PaketCatering::orderBy('nama_paket')->get();

        return view('admin.pesanan.edit', compact('pesanan', 'paket'));
    }

    /**
     * Memperbarui pesanan.
     */
    public function update(Request $request, Pesanan $pesanan)
    {
        $validated = $request->validate([
            'nama_pelanggan' => ['required', 'string', 'max:255'],
            'no_whatsapp' => ['required', 'string', 'max:20'],
            'jenis_acara' => ['required', 'string', 'max:255'],
            'tanggal_acara' => ['required', 'date'],
            'waktu_acara' => ['nullable', 'date_format:H:i'],
            'jumlah_tamu' => ['required', 'integer', 'min:1'],
            'lokasi_acara' => ['required', 'string'],
            'catatan' => ['nullable', 'string'],
            'total_harga' => ['required', 'integer', 'min:0'],
            'status' => [
                'required',
                Rule::in([
                    'menunggu_konfirmasi',
                    'dikonfirmasi',
                    'ditolak',
                    'dibatalkan',
                    'selesai',
                ]),
            ],
            'paket' => ['required', 'array', 'min:1'],
            'paket.*.paket_catering_id' => [
                'required',
                'integer',
                'distinct',
                'exists:paket_catering,id',
            ],
            'paket.*.jumlah' => ['required', 'integer', 'min:1'],
        ]);

        DB::transaction(function () use ($validated, $pesanan) {

            $pesanan->update([
                'nama_pelanggan' => $validated['nama_pelanggan'],
                'no_whatsapp' => $validated['no_whatsapp'],
                'jenis_acara' => $validated['jenis_acara'],
                'tanggal_acara' => $validated['tanggal_acara'],
                'waktu_acara' => $validated['waktu_acara'] ?? null,
                'jumlah_tamu' => $validated['jumlah_tamu'],
                'lokasi_acara' => $validated['lokasi_acara'],
                'catatan' => $validated['catatan'] ?? null,
                'total_harga' => $validated['total_harga'],
                'status' => $validated['status'],
            ]);

            $pesanan->detailPesanan()->delete();

            foreach ($validated['paket'] as $item) {

                $paket = PaketCatering::findOrFail(
                    $item['paket_catering_id']
                );

                DetailPesanan::create([
                    'pesanan_id' => $pesanan->id,
                    'paket_catering_id' => $paket->id,
                    'nama_paket' => $paket->nama_paket,
                    'jumlah' => $item['jumlah'],
                ]);
            }
        });

        return redirect()
            ->route('admin.pesanan.index')
            ->with('success', 'Pesanan berhasil diperbarui.');
    }

    /**
     * Mengarahkan admin ke WhatsApp pelanggan.
     */
    public function whatsapp(Pesanan $pesanan)
    {
        $nomor = preg_replace('/\D+/', '', $pesanan->no_whatsapp);

        if (str_starts_with($nomor, '0')) {
            $nomor = '62' . substr($nomor, 1);
        } elseif (str_starts_with($nomor, '8')) {
            $nomor = '62' . $nomor;
        }

        if (
            !str_starts_with($nomor, '62') ||
            strlen($nomor) < 10 ||
            strlen($nomor) > 15
        ) {
            return back()->with(
                'error',
                'Nomor WhatsApp pelanggan tidak valid.'
            );
        }

        $totalHarga = 'Rp ' . number_format(
            $pesanan->total_harga ?? 0,
            0,
            ',',
            '.'
        );

        $pesan = "Halo {$pesanan->nama_pelanggan},\n\n"
            . "Kami dari Bliss Bali Catering & Event.\n"
            . "Kami menghubungi Anda terkait pesanan dengan kode "
            . "{$pesanan->kode_pesanan}.\n\n"
            . "Total Pembayaran: {$totalHarga}\n\n"
            . "Informasi Pembayaran:\n"
            . "Bank: BCA\n"
            . "Nomor Rekening: 0403519321\n"
            . "Atas Nama: Putu Pramudya Ananta\n\n"
            . "Silakan melakukan pembayaran sesuai informasi di atas. "
            . "Terima kasih telah mempercayakan acara Anda kepada Bliss Bali.";

        $url = 'https://wa.me/' . $nomor
            . '?text=' . urlencode($pesan);

        return redirect()->away($url);
    }

    /**
     * Menghapus pesanan.
     */
    public function destroy(Pesanan $pesanan)
    {
        $pesanan->delete();

        return redirect()
            ->route('admin.pesanan.index')
            ->with('success', 'Pesanan berhasil dihapus.');
    }
}
