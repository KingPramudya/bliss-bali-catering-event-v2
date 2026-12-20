
@extends('customer.layouts.app')

@section('title', 'Form Booking - Bliss Bali Catering & Event')

@section('content')

<style>
    .bliss-booking {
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

    .bliss-booking * {
        box-sizing: border-box;
    }

    .booking-container {
        max-width: 1050px;
        margin: 0 auto;
    }

    /* HEADER */

    .booking-header {
        text-align: center;
        margin-bottom: 45px;
    }

    .booking-eyebrow {
        display: inline-block;
        color: var(--terracotta);
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 3px;
        text-transform: uppercase;
        margin-bottom: 14px;
    }

    .booking-title {
        font-family: 'Cormorant Garamond', serif;
        font-size: clamp(38px, 5vw, 57px);
        line-height: 1.1;
        font-weight: 600;
        color: var(--olive);
        margin: 0 0 14px;
    }

    .booking-subtitle {
        max-width: 570px;
        margin: 0 auto;
        color: var(--muted);
        font-size: 13px;
        line-height: 1.8;
    }

    .booking-decoration {
        width: 55px;
        height: 2px;
        background: var(--gold);
        margin: 22px auto 0;
    }

    /* ALERT */

    .booking-alert {
        background: #E8EFE4;
        color: #3D6340;
        border-left: 3px solid #63835F;
        border-radius: 7px;
        padding: 15px 18px;
        margin-bottom: 22px;
        font-size: 13px;
    }

    /* SECTION CARD */

    .booking-card {
        background: #FFFEFB;
        border: 1px solid #E9E1D3;
        border-radius: 15px;
        padding: 30px 32px;
        margin-bottom: 22px;
    }

    .booking-card-header {
        display: flex;
        align-items: flex-start;
        gap: 15px;
        margin-bottom: 27px;
    }

    .booking-section-number {
        width: 35px;
        height: 35px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--cream);
        color: var(--olive);
        border-radius: 50%;
        font-family: 'Cormorant Garamond', serif;
        font-size: 18px;
        font-weight: 600;
    }

    .booking-section-heading h2 {
        font-family: 'Cormorant Garamond', serif;
        color: var(--olive);
        font-size: 27px;
        line-height: 1.1;
        font-weight: 600;
        margin: 0 0 5px;
    }

    .booking-section-heading p {
        color: var(--muted);
        font-size: 11px;
        margin: 0;
        line-height: 1.6;
    }

    /* PACKAGE LIST */

    .booking-package-list {
        border-top: 1px solid #EAE3D7;
    }

    .booking-package {
        display: flex;
        align-items: center;
        gap: 18px;
        padding: 17px 0;
        border-bottom: 1px solid #EAE3D7;
    }

    .booking-package:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .booking-package-image {
        width: 95px;
        height: 82px;
        flex-shrink: 0;
        overflow: hidden;
        border-radius: 8px 8px 28px 8px;
        background: var(--cream);
    }

    .booking-package-image img {
        width: 100%;
        height: 100%;
        display: block;
        object-fit: cover;
    }

    .booking-package-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--gold);
        font-size: 28px;
    }

    .booking-package-info {
        flex: 1;
        min-width: 0;
    }

    .booking-package-info h4 {
        font-family: 'Cormorant Garamond', serif;
        font-size: 23px;
        font-weight: 600;
        color: var(--olive);
        margin: 0 0 5px;
    }

    .booking-package-info p {
        color: var(--muted);
        font-size: 11px;
        margin: 0;
    }

    .booking-package-quantity {
        flex-shrink: 0;
        background: #F3EEE3;
        color: var(--olive);
        border-radius: 30px;
        padding: 9px 14px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    /* FORM GRID */

    .booking-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        column-gap: 22px;
        row-gap: 20px;
    }

    .booking-field {
        min-width: 0;
    }

    .booking-field.full {
        grid-column: 1 / -1;
    }

    .booking-field label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: var(--brown);
        margin-bottom: 9px;
    }

    .booking-field label span {
        color: var(--terracotta);
    }

    .booking-field input,
    .booking-field select,
    .booking-field textarea {
        width: 100%;
        min-height: 46px;
        padding: 12px 14px;
        border: 1px solid #DDD3C2;
        border-radius: 7px;
        background: #FFFEFB;
        color: var(--brown);
        font-family: 'DM Sans', sans-serif;
        font-size: 12px;
        outline: none;
        transition: border-color .2s, box-shadow .2s;
    }

    .booking-field input::placeholder,
    .booking-field textarea::placeholder {
        color: #B0A596;
    }

    .booking-field input:focus,
    .booking-field select:focus,
    .booking-field textarea:focus {
        border-color: var(--olive-light);
        box-shadow: 0 0 0 3px rgba(57, 70, 56, .08);
    }

    .booking-field select {
        cursor: pointer;
    }

    .booking-field textarea {
        min-height: 115px;
        resize: vertical;
        line-height: 1.7;
    }

    .booking-error {
        color: #B54436;
        font-size: 11px;
        margin-top: 7px;
    }

    /* FORM FOOTER */

    .booking-note {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding: 15px 18px;
        background: #F0EBDD;
        border-radius: 8px;
        margin-bottom: 25px;
    }

    .booking-note-icon {
        color: var(--terracotta);
        font-size: 17px;
        line-height: 1.2;
    }

    .booking-note p {
        color: var(--muted);
        font-size: 11px;
        line-height: 1.7;
        margin: 0;
    }

    .booking-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        padding-top: 5px;
    }

    .booking-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: var(--olive);
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
        transition: color .2s;
    }

    .booking-back:hover {
        color: var(--terracotta);
    }

    .booking-submit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        border: 1px solid var(--olive);
        background: var(--olive);
        color: white;
        padding: 14px 25px;
        border-radius: 5px;
        font-family: 'DM Sans', sans-serif;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: all .25s;
    }

    .booking-submit:hover {
        background: var(--olive-light);
        border-color: var(--olive-light);
        transform: translateY(-2px);
    }

    /* RESPONSIVE */

    @media (max-width: 700px) {
        .bliss-booking {
            padding: 50px 5% 75px;
        }

        .booking-header {
            margin-bottom: 32px;
        }

        .booking-card {
            padding: 23px 19px;
        }

        .booking-grid {
            grid-template-columns: 1fr;
            row-gap: 17px;
        }

        .booking-field.full {
            grid-column: auto;
        }

        .booking-section-heading h2 {
            font-size: 25px;
        }

        .booking-package {
            gap: 12px;
        }

        .booking-package-image {
            width: 75px;
            height: 72px;
        }

        .booking-package-info h4 {
            font-size: 20px;
        }

        .booking-package-quantity {
            padding: 7px 10px;
            font-size: 10px;
        }
    }

    @media (max-width: 430px) {
        .booking-package {
            flex-wrap: wrap;
        }

        .booking-package-info {
            flex: 1;
        }

        .booking-package-quantity {
            margin-left: 87px;
        }

        .booking-actions {
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .booking-submit {
            width: 100%;
        }

        .booking-back {
            justify-content: center;
            padding: 10px;
        }
    }
</style>

<div class="bliss-booking">
    <div class="booking-container">

        {{-- HEADER --}}
        <header class="booking-header">

            <span class="booking-eyebrow">
                Bliss Bali Catering & Event
            </span>

            <h1 class="booking-title">
                Rencanakan Momen Spesial Anda
            </h1>

            <p class="booking-subtitle">
                Ceritakan kebutuhan acara Anda kepada kami.
                Lengkapi informasi berikut agar kami dapat membantu
                mempersiapkan pengalaman catering terbaik.
            </p>

            <div class="booking-decoration"></div>

        </header>

        {{-- SUCCESS MESSAGE --}}
        @if(session('success'))
            <div class="booking-alert">
                {{ session('success') }}
            </div>
        @endif

        <form
            action="{{ route('customer.booking.simpan') }}"
            method="POST"
        >

            @csrf

            {{-- SECTION 1: PACKAGE INFORMATION --}}
            <section class="booking-card">

                <div class="booking-card-header">

                    <div class="booking-section-number">
                        01
                    </div>

                    <div class="booking-section-heading">

                        <h2>Paket Catering Pilihan</h2>

                        <p>
                            Berikut paket catering yang telah Anda pilih.
                        </p>

                    </div>

                </div>

                <div class="booking-package-list">

                    @foreach($paketCatering as $paket)

                        <div class="booking-package">

                            <div class="booking-package-image">

                                @if($paket->kategori && $paket->kategori->foto)

                                    <img
                                        src="{{ asset('storage/' . $paket->kategori->foto) }}"
                                        alt="{{ $paket->nama_paket }}"
                                    >

                                @else

                                    <div class="booking-package-placeholder">
                                        ✿
                                    </div>

                                @endif

                            </div>

                            <div class="booking-package-info">

                                <h4>
                                    {{ $paket->nama_paket }}
                                </h4>

                                <p>
                                    {{ $paket->kategori->nama_kategori ?? 'Paket Catering' }}
                                </p>

                            </div>

                            <div class="booking-package-quantity">
                                {{ $keranjang[$paket->id] }} paket
                            </div>

                        </div>

                    @endforeach

                </div>

            </section>

            {{-- SECTION 2: CUSTOMER INFORMATION --}}
            <section class="booking-card">

                <div class="booking-card-header">

                    <div class="booking-section-number">
                        02
                    </div>

                    <div class="booking-section-heading">

                        <h2>Informasi Pelanggan</h2>

                        <p>
                            Masukkan informasi kontak agar kami dapat menghubungi Anda.
                        </p>

                    </div>

                </div>

                <div class="booking-grid">

                    <div class="booking-field">

                        <label for="nama_pelanggan">
                            Nama Lengkap <span>*</span>
                        </label>

                        <input
                            type="text"
                            id="nama_pelanggan"
                            name="nama_pelanggan"
                            value="{{ old('nama_pelanggan', session('booking.nama_pelanggan')) }}"
                            placeholder="Masukkan nama lengkap"
                            required
                        >

                        @error('nama_pelanggan')
                            <div class="booking-error">{{ $message }}</div>
                        @enderror

                    </div>

                    <div class="booking-field">

                        <label for="nomor_whatsapp">
                            Nomor WhatsApp <span>*</span>
                        </label>

                        <input
                            type="tel"
                            id="nomor_whatsapp"
                            name="nomor_whatsapp"
                            value="{{ old('nomor_whatsapp', session('booking.nomor_whatsapp')) }}"
                            placeholder="Contoh: 081234567890"
                            required
                        >

                        @error('nomor_whatsapp')
                            <div class="booking-error">{{ $message }}</div>
                        @enderror

                    </div>

                </div>

            </section>

            {{-- SECTION 3: EVENT INFORMATION --}}
            <section class="booking-card">

                <div class="booking-card-header">

                    <div class="booking-section-number">
                        03
                    </div>

                    <div class="booking-section-heading">

                        <h2>Informasi Acara</h2>

                        <p>
                            Berikan detail acara agar kebutuhan catering dapat dipersiapkan.
                        </p>

                    </div>

                </div>

                <div class="booking-grid">

                    <div class="booking-field">

                        <label for="jenis_acara">
                            Jenis Acara <span>*</span>
                        </label>

                        <select id="jenis_acara" name="jenis_acara" required>

                            <option value="">
                                Pilih jenis acara
                            </option>

                            @foreach([
                                'Pernikahan',
                                'Upacara Adat Bali',
                                'Acara Keluarga',
                                'Seminar',
                                'Gathering Perusahaan',
                                'Pembukaan Bisnis',
                                'Acara Kampus',
                                'Acara Liburan',
                                'Lainnya'
                            ] as $jenis)

                                <option
                                    value="{{ $jenis }}"
                                    @selected(old('jenis_acara', session('booking.jenis_acara')) == $jenis)
                                >
                                    {{ $jenis }}
                                </option>

                            @endforeach

                        </select>

                        @error('jenis_acara')
                            <div class="booking-error">{{ $message }}</div>
                        @enderror

                    </div>

                    <div class="booking-field">

                        <label for="jumlah_tamu">
                            Estimasi Jumlah Tamu <span>*</span>
                        </label>

                        <input
                            type="number"
                            id="jumlah_tamu"
                            name="jumlah_tamu"
                            min="1"
                            value="{{ old('jumlah_tamu', session('booking.jumlah_tamu')) }}"
                            placeholder="Contoh: 100"
                            required
                        >

                        @error('jumlah_tamu')
                            <div class="booking-error">{{ $message }}</div>
                        @enderror

                    </div>

                    <div class="booking-field">

                        <label for="tanggal_acara">
                            Tanggal Acara <span>*</span>
                        </label>

                        <input
                            type="date"
                            id="tanggal_acara"
                            name="tanggal_acara"
                            min="{{ date('Y-m-d') }}"
                            value="{{ old('tanggal_acara', session('booking.tanggal_acara')) }}"
                            required
                        >

                        @error('tanggal_acara')
                            <div class="booking-error">{{ $message }}</div>
                        @enderror

                    </div>

                    <div class="booking-field">

                        <label for="waktu_acara">
                            Waktu Acara <span>*</span>
                        </label>

                        <input
                            type="time"
                            id="waktu_acara"
                            name="waktu_acara"
                            value="{{ old('waktu_acara', session('booking.waktu_acara')) }}"
                            required
                        >

                        @error('waktu_acara')
                            <div class="booking-error">{{ $message }}</div>
                        @enderror

                    </div>

                    <div class="booking-field full">

                        <label for="lokasi_acara">
                            Lokasi Acara <span>*</span>
                        </label>

                        <input
                            type="text"
                            id="lokasi_acara"
                            name="lokasi_acara"
                            value="{{ old('lokasi_acara', session('booking.lokasi_acara')) }}"
                            placeholder="Masukkan alamat atau lokasi acara"
                            required
                        >

                        @error('lokasi_acara')
                            <div class="booking-error">{{ $message }}</div>
                        @enderror

                    </div>

                    <div class="booking-field full">

                        <label for="catatan">
                            Catatan Tambahan
                        </label>

                        <textarea
                            id="catatan"
                            name="catatan"
                            placeholder="Tuliskan kebutuhan khusus atau informasi tambahan jika ada"
                        >{{ old('catatan', session('booking.catatan')) }}</textarea>

                        @error('catatan')
                            <div class="booking-error">{{ $message }}</div>
                        @enderror

                    </div>

                </div>

            </section>

            {{-- INFORMATION NOTE --}}
            <div class="booking-note">

                <div class="booking-note-icon">
                    ✦
                </div>

                <p>
                    Pastikan seluruh informasi yang Anda masukkan sudah benar.
                    Setelah formulir dikirim, Anda akan melanjutkan ke tahap
                    ringkasan pemesanan.
                </p>

            </div>

            {{-- ACTIONS --}}
            <div class="booking-actions">

                <a
                    href="{{ route('customer.keranjang') }}"
                    class="booking-back"
                >
                    <span>←</span>
                    Kembali ke Keranjang
                </a>

                <button type="submit" class="booking-submit">
                    Lanjutkan ke Ringkasan
                    <span>→</span>
                </button>

            </div>

        </form>

    </div>
</div>

@endsection
