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
    .bliss-summary {
        --ivory: #F8F5EC;
        --cream: #EFE7D8;
        --olive: #394638;
        --olive-light: #596A50;
        --terracotta: #B66E4D;
        --gold: #C5A46D;
        --brown: #514437;
        --muted: #827666;

        background: var(--ivory);
        min-height: 75vh;
        padding: 70px 7% 100px;
        color: var(--brown);
        font-family: 'DM Sans', sans-serif;
    }

    .bliss-summary * {
        box-sizing: border-box;
    }

    .summary-container {
        max-width: 1050px;
        margin: 0 auto;
    }

    /* HEADER */

    .summary-header {
        text-align: center;
        margin-bottom: 42px;
    }

    .summary-eyebrow {
        display: inline-block;
        color: var(--terracotta);
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 3px;
        text-transform: uppercase;
        margin-bottom: 13px;
    }

    .summary-header h1 {
        font-family: 'Cormorant Garamond', serif;
        font-size: clamp(39px, 5vw, 56px);
        line-height: 1.1;
        font-weight: 600;
        color: var(--olive);
        margin: 0 0 12px;
    }

    .summary-header p {
        max-width: 550px;
        margin: 0 auto;
        color: var(--muted);
        font-size: 13px;
        line-height: 1.8;
    }

    .summary-decoration {
        width: 55px;
        height: 2px;
        background: var(--gold);
        margin: 21px auto 0;
    }

    /* PROGRESS */

    .summary-progress {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 12px;
        margin-bottom: 38px;
    }

    .progress-step {
        display: flex;
        align-items: center;
        gap: 8px;
        color: var(--olive);
        font-size: 11px;
        font-weight: 600;
    }

    .progress-number {
        width: 27px;
        height: 27px;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 50%;
        background: var(--olive);
        color: white;
        font-size: 11px;
    }

    .progress-line {
        width: 35px;
        height: 1px;
        background: var(--gold);
    }

    /* CARDS */

    .summary-card {
        background: #FFFEFB;
        border: 1px solid #E9E1D3;
        border-radius: 15px;
        padding: 29px 32px;
        margin-bottom: 20px;
    }

    .summary-card-header {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 25px;
    }

    .summary-section-number {
        width: 35px;
        height: 35px;
        flex-shrink: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 50%;
        background: var(--cream);
        color: var(--olive);
        font-family: 'Cormorant Garamond', serif;
        font-size: 18px;
        font-weight: 600;
    }

    .summary-section-heading h2 {
        font-family: 'Cormorant Garamond', serif;
        color: var(--olive);
        font-size: 26px;
        font-weight: 600;
        margin: 0 0 3px;
    }

    .summary-section-heading p {
        color: var(--muted);
        font-size: 11px;
        margin: 0;
    }

    /* CUSTOMER AND EVENT DATA */

    .summary-data {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        column-gap: 30px;
        row-gap: 23px;
        padding-top: 23px;
        border-top: 1px solid #EAE3D7;
    }

    .summary-field {
        min-width: 0;
    }

    .summary-field.full {
        grid-column: 1 / -1;
    }

    .summary-label {
        display: block;
        color: var(--muted);
        font-size: 11px;
        margin-bottom: 7px;
    }

    .summary-value {
        color: var(--olive);
        font-size: 13px;
        font-weight: 600;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    /* PACKAGE */

    .summary-package-list {
        border-top: 1px solid #EAE3D7;
    }

    .summary-package {
        display: flex;
        align-items: center;
        gap: 18px;
        padding: 17px 0;
        border-bottom: 1px solid #EAE3D7;
    }

    .summary-package:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .summary-package-image {
        width: 95px;
        height: 82px;
        flex-shrink: 0;
        overflow: hidden;
        border-radius: 8px 8px 28px 8px;
        background: var(--cream);
    }

    .summary-package-image img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .summary-package-placeholder {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
        color: var(--gold);
        font-size: 28px;
    }

    .summary-package-info {
        flex: 1;
        min-width: 0;
    }

    .summary-package-info h4 {
        font-family: 'Cormorant Garamond', serif;
        font-size: 23px;
        font-weight: 600;
        color: var(--olive);
        margin: 0 0 5px;
    }

    .summary-package-info p {
        color: var(--muted);
        font-size: 11px;
        margin: 0;
    }

    .summary-quantity {
        flex-shrink: 0;
        background: #F3EEE3;
        color: var(--olive);
        padding: 9px 14px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    /* INFORMATION NOTE */

    .summary-note {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        background: #F0EBDD;
        border-radius: 9px;
        padding: 20px;
        margin-top: 27px;
    }

    .summary-note-icon {
        color: var(--terracotta);
        font-size: 20px;
        line-height: 1;
    }

    .summary-note-content strong {
        display: block;
        color: var(--olive);
        font-size: 12px;
        margin-bottom: 5px;
    }

    .summary-note-content p {
        color: var(--muted);
        font-size: 11px;
        line-height: 1.8;
        margin: 0;
    }

    /* ACTIONS */

    .summary-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-top: 28px;
    }

    .summary-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: var(--olive);
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
        transition: color .2s;
    }

    .summary-back:hover {
        color: var(--terracotta);
    }

    .summary-buttons {
        display: flex;
        align-items: center;
        gap: 11px;
        flex-wrap: wrap;
    }

    .summary-download,
    .summary-whatsapp {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 13px 19px;
        border-radius: 5px;
        text-decoration: none;
        font-family: 'DM Sans', sans-serif;
        font-size: 11px;
        font-weight: 600;
        transition: all .2s;
    }

    .summary-download {
        background: transparent;
        border: 1px solid #B8B5A2;
        color: var(--olive);
    }

    .summary-download:hover {
        background: var(--cream);
        border-color: var(--olive);
        color: var(--olive);
    }

    .summary-whatsapp {
        background: #267B50;
        border: 1px solid #267B50;
        color: white;
    }

    .summary-whatsapp:hover {
        background: #1D6340;
        border-color: #1D6340;
        color: white;
    }

    /* FINISH */

    .summary-finish-area {
        margin-top: 28px;
        padding: 25px 0 0;
        border-top: 1px solid #DED5C5;
        text-align: right;
    }

    .summary-finish-info {
        color: var(--muted);
        font-size: 11px;
        line-height: 1.7;
        margin: 0 0 14px;
    }

    .summary-finish {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 14px 23px;
        border: 1px solid var(--olive);
        border-radius: 5px;
        background: var(--olive);
        color: white;
        font-family: 'DM Sans', sans-serif;
        font-size: 11px;
        font-weight: 600;
        cursor: pointer;
        transition: all .2s;
    }

    .summary-finish:hover {
        background: var(--olive-light);
        border-color: var(--olive-light);
        transform: translateY(-2px);
    }

    /* SWEETALERT */

    .bliss-swal-popup {
        border-radius: 16px !important;
        padding: 30px !important;
        font-family: 'DM Sans', sans-serif !important;
    }

    .bliss-swal-title {
        font-family: 'Cormorant Garamond', serif !important;
        color: #394638 !important;
        font-size: 28px !important;
    }

    .bliss-swal-html {
        color: #827666 !important;
        font-size: 13px !important;
        line-height: 1.8 !important;
    }

    .bliss-swal-confirm {
        background: #394638 !important;
        color: white !important;
        border-radius: 6px !important;
        padding: 12px 22px !important;
        font-weight: 600 !important;
        border: none !important;
    }

    .bliss-swal-cancel {
        background: #EFE7D8 !important;
        color: #514437 !important;
        border-radius: 6px !important;
        padding: 12px 22px !important;
        font-weight: 600 !important;
        border: 1px solid #D5C8B5 !important;
    }

    /* RESPONSIVE */

    @media (max-width: 700px) {
        .bliss-summary {
            padding: 50px 5% 75px;
        }

        .summary-card {
            padding: 23px 19px;
        }

        .summary-data {
            grid-template-columns: 1fr;
            row-gap: 18px;
        }

        .summary-field.full {
            grid-column: auto;
        }

        .summary-package {
            gap: 12px;
        }

        .summary-package-image {
            width: 75px;
            height: 72px;
        }

        .summary-package-info h4 {
            font-size: 20px;
        }

        .summary-progress {
            gap: 7px;
        }

        .progress-step {
            font-size: 10px;
            gap: 5px;
        }

        .progress-line {
            width: 18px;
        }

        .summary-actions {
            align-items: stretch;
        }

        .summary-buttons {
            width: 100%;
        }

        .summary-buttons a {
            flex: 1;
            text-align: center;
        }

        .summary-finish-area {
            text-align: left;
        }
    }

    @media (max-width: 430px) {
        .summary-package {
            flex-wrap: wrap;
        }

        .summary-quantity {
            margin-left: 87px;
        }

        .summary-buttons {
            flex-direction: column;
            align-items: stretch;
        }

        .summary-buttons a {
            width: 100%;
        }

        .summary-progress {
            flex-wrap: wrap;
        }

        .summary-step-label {
            display: none;
        }

        .summary-finish {
            width: 100%;
        }
    }
</style>

<div class="bliss-summary">

    <div class="summary-container">

        {{-- HEADER --}}
        <header class="summary-header">

            <span class="summary-eyebrow">
                Bliss Bali Catering & Event
            </span>

            <h1>Ringkasan Pemesanan</h1>

            <p>
                Periksa kembali seluruh informasi pemesanan Anda
                sebelum mengirimkan permintaan booking kepada tim kami.
            </p>

            <div class="summary-decoration"></div>

        </header>

        {{-- PROGRESS --}}
        <div class="summary-progress">

            <div class="progress-step">
                <span class="progress-number">✓</span>
                <span class="summary-step-label">Pilih Paket</span>
            </div>

            <div class="progress-line"></div>

            <div class="progress-step">
                <span class="progress-number">✓</span>
                <span class="summary-step-label">Form Booking</span>
            </div>

            <div class="progress-line"></div>

            <div class="progress-step">
                <span class="progress-number">03</span>
                <span class="summary-step-label">Ringkasan</span>
            </div>

        </div>

        {{-- CUSTOMER INFORMATION --}}
        <section class="summary-card">

            <div class="summary-card-header">

                <div class="summary-section-number">01</div>

                <div class="summary-section-heading">
                    <h2>Informasi Pelanggan</h2>
                    <p>Informasi kontak pemesan catering.</p>
                </div>

            </div>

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

        </section>

        {{-- EVENT INFORMATION --}}
        <section class="summary-card">

            <div class="summary-card-header">

                <div class="summary-section-number">02</div>

                <div class="summary-section-heading">
                    <h2>Informasi Acara</h2>
                    <p>Detail acara yang akan diselenggarakan.</p>
                </div>

            </div>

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

        </section>

        {{-- PACKAGE INFORMATION --}}
        <section class="summary-card">

            <div class="summary-card-header">

                <div class="summary-section-number">03</div>

                <div class="summary-section-heading">
                    <h2>Paket Catering Pilihan</h2>
                    <p>Daftar paket catering yang Anda pilih.</p>
                </div>

            </div>

            <div class="summary-package-list">

                @foreach($paketCatering as $paket)

                    <div class="summary-package">

                        <div class="summary-package-image">

                            @if($paket->kategori && $paket->kategori->foto)

                                <img
                                    src="{{ asset('storage/' . $paket->kategori->foto) }}"
                                    alt="{{ $paket->nama_paket }}"
                                >

                            @else

                                <div class="summary-package-placeholder">
                                    ✿
                                </div>

                            @endif

                        </div>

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

        </section>

        {{-- INFORMATION --}}
        <div class="summary-note">

            <div class="summary-note-icon">✦</div>

            <div class="summary-note-content">

                <strong>Informasi Pemesanan</strong>

                <p>
                    Ringkasan ini merupakan informasi awal permintaan catering Anda.
                    Tim Bliss Bali Catering & Event akan menghubungi Anda untuk
                    melakukan konfirmasi lebih lanjut. Pastikan Anda mengirimkan
                    pesan WhatsApp beserta lampiran PDF.
                </p>

            </div>

        </div>

        {{-- MAIN ACTIONS --}}
        <div class="summary-actions">

            <a
                href="{{ route('customer.booking.form') }}"
                class="summary-back"
            >
                <span>←</span>
                Kembali ke Form Booking
            </a>

            <div class="summary-buttons">

                <a
                    href="{{ route('customer.booking.pdf') }}"
                    class="summary-download"
                >
                    ↓ Unduh PDF
                </a>

                <a
                    href="{{ $urlWhatsApp }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="summary-whatsapp"
                >
                    Kirim melalui WhatsApp →
                </a>

            </div>

        </div>

        {{-- FINISH BOOKING --}}
        <div class="summary-finish-area">

            <p class="summary-finish-info">
                Pastikan pesan WhatsApp dan PDF sudah dikirim sebelum menyelesaikan proses.
            </p>

            <form
                action="{{ route('customer.booking.selesai') }}"
                method="POST"
                id="formSelesaiBooking"
            >

                @csrf

                <button type="submit" class="summary-finish">
                    Saya Sudah Mengirim Booking
                    <span>✓</span>
                </button>

            </form>

        </div>

    </div>

</div>

@endsection

@push('scripts')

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
