<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\PaketCatering;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $keranjang = session()->get('keranjang', []);

        $paketIds = array_keys($keranjang);

        $paketCatering = PaketCatering::with(['kategori', 'itemMenu'])
            ->whereIn('id', $paketIds)
            ->where('status', true)
            ->whereHas('kategori', function ($query) {
                $query->where('status', true);
            })
            ->get();

        return view('customer.keranjang.index', compact(
            'keranjang',
            'paketCatering'
        ));
    }

    public function tambah(Request $request, PaketCatering $paket)
    {
        abort_unless(
            $paket->status &&
            $paket->kategori &&
            $paket->kategori->status,
            404
        );

        $keranjang = session()->get('keranjang', []);

        $jumlah = $request->validate([
            'jumlah' => ['required', 'integer', 'min:1', 'max:100'],
        ])['jumlah'];

        $id = $paket->id;

        $keranjang[$id] = ($keranjang[$id] ?? 0) + $jumlah;

        session()->put('keranjang', $keranjang);

        return redirect()
            ->route('customer.keranjang')
            ->with('success', 'Paket berhasil ditambahkan ke keranjang.');
    }

    public function update(Request $request, PaketCatering $paket)
    {
        $data = $request->validate([
            'jumlah' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        $keranjang = session()->get('keranjang', []);

        if (!array_key_exists($paket->id, $keranjang)) {
            return redirect()->route('customer.keranjang');
        }

        $keranjang[$paket->id] = $data['jumlah'];

        session()->put('keranjang', $keranjang);

        return redirect()
            ->route('customer.keranjang')
            ->with('success', 'Jumlah paket berhasil diperbarui.');
    }

    public function hapus(PaketCatering $paket)
    {
        $keranjang = session()->get('keranjang', []);

        unset($keranjang[$paket->id]);

        session()->put('keranjang', $keranjang);

        return redirect()
            ->route('customer.keranjang')
            ->with('success', 'Paket berhasil dihapus dari keranjang.');
    }
}
