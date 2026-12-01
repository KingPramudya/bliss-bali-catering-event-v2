@extends('customer.layouts.app')

@section('title', 'Ringkasan Booking - Bliss Bali Catering & Event')

@section('content')

@php
    $nomorTujuan = preg_replace('/\D+/', '', $booking['nomor_whatsapp']);

    if (str_starts_with($nomorTujuan, '0')) {
        $nomorTujuan = '62' . substr($nomorTujuan, 1);
    } elseif (str_starts_with($nomorTujuan, '8')) {
        $nomorTujuan = '62' . $nomorTujuan;
    }

    $daftarPaket = [];

    foreach ($paketCatering as $paket) {
        $daftarPaket[] = '- ' . $paket->nama_paket
            . ' (' . $keranjang[$paket->id] . ' paket)';
    }

    $pesanWhatsApp = implode("\n", [
        'Halo Bliss Bali Catering & Event, saya ingin mengajukan booking catering.',
        '',
        'INFORMASI PELANGGAN',
        'Nama: ' . $booking['nama_pelanggan'],
        'WhatsApp: ' . $booking['nomor_whatsapp'],
        '',
        'INFORMASI ACARA',
        'Jenis acara: ' . $booking['jenis_acara'],
        'Tanggal: ' . \Carbon\Carbon::parse($booking['tanggal_acara'])->translatedFormat('d F Y'),
        'Waktu: ' . $booking['waktu_acara'] . ' WITA',
        'Jumlah tamu: ' . number_format($booking['jumlah_tamu'], 0, ',', '.') . ' orang',
        'Lokasi: ' . $booking['lokasi_acara'],
        '',
        'PAKET CATERING',
        ...$daftarPaket,
        '',
        'Catatan: ' . ($booking['catatan'] ?: 'Tidak ada catatan tambahan.'),
        '',
        'Saya juga akan melampirkan PDF ringkasan booking.',
        'Mohon informasi dan konfirmasi lebih lanjut. Terima kasih.'
    ]);

    $urlWhatsApp = 'https://wa.me/' . $nomorTujuan
        . '?text=' . rawurlencode($pesanWhatsApp);
@endphp

<style>
    .summary-page {
        background: #FFF9F0;
        min-height: 700px;
        padding: 55px 7%;
        color: #494136;
        font-family: 'Poppins', sans-serif;
    }

    .summary-container {
        max-width: 950px;
        margin: auto;
    }

    .summary-heading {
        text-align: center;
        margin-bottom: 35px;
    }

    .summary-heading span {
        color: #AD7926;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 2px;
    }

    .summary-heading h1 {
        font-family: 'Playfair Display', serif;
        font-size: 38px;
        font-weight: 700;
        margin: 10px 0;
    }

    .summary-heading p {
        color: #917B5B;
        font-size: 14px;
    }

    .summary-card {
        background: white;
        border: 1px solid #E9C98D;
        border-radius: 12px;
        padding: 28px;
        margin-bottom: 22px;
    }

    .summary-section-title {
        font-family: 'Playfair Display', serif;
        font-size: 23px;
        font-weight: 700;
        margin-bottom: 22px;
        padding-bottom: 13px;
        border-bottom: 1px solid #F0E5D4;
    }

    .summary-data {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 22px;
    }

    .summary-field {
        min-width: 0;
    }

    .summary-field.full {
        grid-column: 1 / -1;
    }

    .summary-label {
        display: block;
        color: #917B5B;
        font-size: 12px;
        margin-bottom: 6px;
    }

    .summary-value {
        color: #494136;
        font-size: 14px;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .summary-package {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 15px 0;
        border-bottom: 1px solid #F0E5D4;
    }

    .summary-package:last-child {
        border-bottom: none;
    }

    .summary-package img,
    .summary-package-placeholder {
        width: 85px;
        height: 75px;
        border-radius: 7px;
        object-fit: cover;
        flex-shrink: 0;
    }

    .summary-package-placeholder {
        display: flex;
        align-items: center;
        justify-content: center;
        background: #F3EBDD;
        color: #AD7926;
        font-size: 25px;
    }

    .summary-package-info {
        flex: 1;
        min-width: 0;
    }

    .summary-package-info h4 {
        font-family: 'Playfair Display', serif;
        font-size: 18px;
        margin-bottom: 5px;
    }

    .summary-package-info p {
        color: #917B5B;
        font-size: 12px;
        margin: 0;
    }

    .summary-quantity {
        color: #986717;
        font-size: 13px;
        font-weight: 600;
        white-space: nowrap;
    }

    .summary-note {
        background: #F3EBDD;
        border-left: 4px solid #AD7926;
        padding: 18px;
        border-radius: 5px;
        color: #75654F;
        font-size: 13px;
        line-height: 1.8;
        margin-top: 22px;
    }

    .summary-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-top: 28px;
    }

    .summary-back {
        color: #986717;
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
    }

    .summary-back:hover {
        color: #6F4A0C;
    }

    .summary-buttons {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        align-items: center;
    }

    .summary-download,
    .summary-whatsapp,
    .summary-finish {
        display: inline-block;
        padding: 14px 22px;
        border-radius: 7px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
    }

    .summary-download {
        background: #F3EBDD;
        border: 1px solid #D5B77E;
        color: #805714;
    }

    .summary-download:hover {
        background: #EADCC5;
        color: #805714;
    }

    .summary-whatsapp {
        background: #218B54;
        color: white;
    }

    .summary-whatsapp:hover {
        background: #176B40;
        color: white;
    }

    .summary-finish {
        border: none;
        background: linear-gradient(100deg, #D99316, #A66A00);
        color: white;
    }

    .summary-finish:hover {
        background: #8E5E0B;
        color: white;
    }

    .summary-finish-info {
        font-size: 12px;
        color: #917B5B;
        margin-top: 18px;
        text-align: right;
    }

    /* SweetAlert2 Bliss Bali Theme */
    .bliss-swal-popup {
        border-radius: 16px !important;
        padding: 30px !important;
        font-family: 'Poppins', sans-serif !important;
    }

    .bliss-swal-title {
        font-family: 'Playfair Display', serif !important;
        color: #494136 !important;
        font-size: 25px !important;
    }

    .bliss-swal-html {
        color: #75654F !important;
        font-size: 14px !important;
        line-height: 1.8 !important;
    }

    .bliss-swal-confirm {
        background: linear-gradient(100deg, #D99316, #A66A00) !important;
        color: white !important;
        border-radius: 7px !important;
        padding: 12px 22px !important;
        font-weight: 600 !important;
        border: none !important;
    }

    .bliss-swal-cancel {
        background: #F3EBDD !important;
        color: #805714 !important;
        border-radius: 7px !important;
        padding: 12px 22px !important;
        font-weight: 600 !important;
        border: 1px solid #D5B77E !important;
    }

    @media(max-width: 650px) {
        .summary-page {
            padding: 35px 5%;
        }

        .summary-heading h1 {
            font-size: 30px;
        }

        .summary-card {
            padding: 20px;
        }

        .summary-data {
            grid-template-columns: 1fr;
        }

        .summary-field.full {
            grid-column: auto;
        }

        .summary-package {
            flex-wrap: wrap;
        }

        .summary-actions {
            align-items: flex-start;
        }

        .summary-buttons {
            width: 100%;
        }

        .summary-finish-info {
            text-align: left;
        }
    }
</style>

<div class="summary-page">
    <div class="summary-container">

        <div class="summary-heading">
            <span>BLISS BALI CATERING & EVENT</span>
            <h1>Ringkasan Booking</h1>
            <p>Periksa kembali informasi booking Anda sebelum melanjutkan.</p>
        </div>

        <div class="summary-card">
            <h2 class="summary-section-title">Informasi Pelanggan</h2>

            <div class="summary-data">
                <div class="summary-field">
                    <span class="summary-label">Nama Lengkap</span>
                    <div class="summary-value">
                        {{ $booking['nama_pelanggan'] }}
                    </div>
                </div>

                <div class="summary-field">
                    <span class="summary-label">Nomor WhatsApp</span>
                    <div class="summary-value">
                        {{ $booking['nomor_whatsapp'] }}
                    </div>
                </div>
            </div>
        </div>

        <div class="summary-card">
            <h2 class="summary-section-title">Informasi Acara</h2>

            <div class="summary-data">
                <div class="summary-field">
                    <span class="summary-label">Jenis Acara</span>
                    <div class="summary-value">
                        {{ $booking['jenis_acara'] }}
                    </div>
                </div>

                <div class="summary-field">
                    <span class="summary-label">Estimasi Jumlah Tamu</span>
                    <div class="summary-value">
                        {{ number_format($booking['jumlah_tamu'], 0, ',', '.') }} orang
                    </div>
                </div>

                <div class="summary-field">
                    <span class="summary-label">Tanggal Acara</span>
                    <div class="summary-value">
                        {{ \Carbon\Carbon::parse($booking['tanggal_acara'])->translatedFormat('d F Y') }}
                    </div>
                </div>

                <div class="summary-field">
                    <span class="summary-label">Waktu Acara</span>
                    <div class="summary-value">
                        {{ $booking['waktu_acara'] }} WITA
                    </div>
                </div>

                <div class="summary-field full">
                    <span class="summary-label">Lokasi Acara</span>
                    <div class="summary-value">
                        {{ $booking['lokasi_acara'] }}
                    </div>
                </div>

                <div class="summary-field full">
                    <span class="summary-label">Catatan Tambahan</span>
                    <div class="summary-value">
                        {{ $booking['catatan'] ?: 'Tidak ada catatan tambahan.' }}
                    </div>
                </div>
            </div>
        </div>

        <div class="summary-card">
            <h2 class="summary-section-title">Paket Catering yang Dipilih</h2>

            @foreach($paketCatering as $paket)
                <div class="summary-package">

                    @if($paket->kategori && $paket->kategori->foto)
                        <img
                            src="{{ asset('storage/' . $paket->kategori->foto) }}"
                            alt="{{ $paket->nama_paket }}">
                    @else
                        <div class="summary-package-placeholder">✿</div>
                    @endif

                    <div class="summary-package-info">
                        <h4>{{ $paket->nama_paket }}</h4>
                        <p>
                            {{ $paket->kategori->nama_kategori ?? 'Paket Catering' }}
                        </p>
                    </div>

                    <div class="summary-quantity">
                        {{ $keranjang[$paket->id] }} paket
                    </div>
                </div>
            @endforeach
        </div>

        <div class="summary-note">
            <strong>Informasi:</strong>
            Ringkasan ini merupakan informasi awal permintaan catering Anda.
            Tim Bliss Bali Catering & Event akan menghubungi Anda untuk
            melakukan konfirmasi lebih lanjut.
        </div>

        <div class="summary-actions">

            <a href="{{ route('customer.booking.form') }}"
               class="summary-back">
                ← Kembali ke Form Booking
            </a>

            <div class="summary-buttons">

                <a href="{{ route('customer.booking.pdf') }}"
                   class="summary-download">
                    Unduh PDF
                </a>

                <a href="{{ $urlWhatsApp }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="summary-whatsapp">
                    Kirim melalui WhatsApp
                </a>

            </div>
        </div>

        <div class="summary-finish-info">
            Pastikan pesan WhatsApp dan PDF sudah dikirim sebelum menyelesaikan proses.
        </div>

        <div class="summary-actions" style="justify-content: flex-end; margin-top: 12px;">

            <form
                action="{{ route('customer.booking.selesai') }}"
                method="POST"
                id="formSelesaiBooking"
            >
                @csrf

                <button type="submit" class="summary-finish">
                    Saya Sudah Mengirim Booking
                </button>
            </form>

        </div>

    </div>
</div>

@endsection

@push('scripts')

<!-- Library SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const formSelesai = document.getElementById('formSelesaiBooking');

    if (!formSelesai) {
        return;
    }

    formSelesai.addEventListener('submit', function (event) {

        event.preventDefault();

        Swal.fire({
            title: 'Selesaikan Booking?',
            text: 'Pastikan pesan WhatsApp dan PDF sudah Anda kirim. Data booking dan keranjang akan dikosongkan.',
            icon: 'question',

            showCancelButton: true,

            confirmButtonText: 'Ya, Selesaikan',
            cancelButtonText: 'Batalkan',

            reverseButtons: true,
            buttonsStyling: false,

            customClass: {
                popup: 'bliss-swal-popup',
                title: 'bliss-swal-title',
                htmlContainer: 'bliss-swal-html',
                confirmButton: 'bliss-swal-confirm',
                cancelButton: 'bliss-swal-cancel'
            }

        }).then((result) => {

            if (result.isConfirmed) {
                formSelesai.submit();
            }

        });

    });

});
</script>

@endpush
