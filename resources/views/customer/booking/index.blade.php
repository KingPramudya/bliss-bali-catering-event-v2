@extends('customer.layouts.app')

@section('title', 'Form Booking - Bliss Bali Catering & Event')

@section('content')

<style>
    .booking-page {
        background: #FFF9F0;
        min-height: 700px;
        padding: 55px 7%;
        color: #494136;
        font-family: 'Poppins', sans-serif;
    }

    .booking-container {
        max-width: 1050px;
        margin: auto;
    }

    .booking-title {
        font-family: 'Playfair Display', serif;
        font-size: 38px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .booking-subtitle {
        color: #917B5B;
        margin-bottom: 35px;
    }

    .booking-card {
        background: white;
        border: 1px solid #E9C98D;
        border-radius: 13px;
        padding: 30px;
        margin-bottom: 25px;
    }

    .booking-section-title {
        font-family: 'Playfair Display', serif;
        font-size: 25px;
        margin-bottom: 22px;
        color: #494136;
    }

    .booking-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .booking-field {
        margin-bottom: 5px;
    }

    .booking-field.full {
        grid-column: 1 / -1;
    }

    .booking-field label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 9px;
        color: #59452B;
    }

    .booking-field input,
    .booking-field select,
    .booking-field textarea {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #DCC69F;
        border-radius: 7px;
        background: #FFFEFC;
        color: #494136;
        font-family: 'Poppins', sans-serif;
        font-size: 13px;
        outline: none;
    }

    .booking-field input:focus,
    .booking-field select:focus,
    .booking-field textarea:focus {
        border-color: #AD7926;
        box-shadow: 0 0 0 3px rgba(173, 121, 38, .10);
    }

    .booking-field textarea {
        min-height: 110px;
        resize: vertical;
    }

    .booking-error {
        color: #B54436;
        font-size: 12px;
        margin-top: 6px;
    }

    .booking-package {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 15px 0;
        border-bottom: 1px solid #F0E5D4;
    }

    .booking-package:last-child {
        border-bottom: none;
    }

    .booking-package img {
        width: 85px;
        height: 75px;
        object-fit: cover;
        border-radius: 7px;
    }

    .booking-package-placeholder {
        width: 85px;
        height: 75px;
        display: flex;
        justify-content: center;
        align-items: center;
        background: #F3EBDD;
        color: #AD7926;
        border-radius: 7px;
        font-size: 25px;
    }

    .booking-package-info {
        flex: 1;
    }

    .booking-package-info h4 {
        font-family: 'Playfair Display', serif;
        font-size: 17px;
        margin-bottom: 5px;
    }

    .booking-package-info p {
        color: #917B5B;
        font-size: 12px;
        margin: 0;
    }

    .booking-package-quantity {
        color: #986717;
        font-weight: 600;
        font-size: 13px;
        white-space: nowrap;
    }

    .booking-alert {
        background: #E8F5E9;
        color: #28643A;
        border-radius: 7px;
        padding: 13px 16px;
        margin-bottom: 20px;
        font-size: 13px;
    }

    .booking-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
    }

    .booking-back {
        color: #986717;
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
    }

    .booking-submit {
        border: none;
        background: linear-gradient(100deg, #D99316, #A66A00);
        color: white;
        padding: 14px 25px;
        border-radius: 7px;
        font-family: 'Poppins', sans-serif;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
    }

    .booking-submit:hover {
        background: #8E5E0B;
    }

    @media(max-width: 700px) {
        .booking-page {
            padding: 35px 5%;
        }

        .booking-grid {
            grid-template-columns: 1fr;
        }

        .booking-field.full {
            grid-column: auto;
        }

        .booking-card {
            padding: 20px;
        }

        .booking-title {
            font-size: 30px;
        }

        .booking-package {
            flex-wrap: wrap;
        }
    }
</style>

<div class="booking-page">
    <div class="booking-container">

        <h1 class="booking-title">Form Booking</h1>

        <p class="booking-subtitle">
            Lengkapi informasi diri dan acara Anda untuk melanjutkan pemesanan catering.
        </p>

        @if(session('success'))
            <div class="booking-alert">
                {{ session('success') }}
            </div>
        @endif

        <form
            action="{{ route('customer.booking.simpan') }}"
            method="POST">

            @csrf

            <!-- INFORMASI PAKET -->
            <div class="booking-card">

                <h2 class="booking-section-title">
                    Paket Catering yang Dipilih
                </h2>

                @foreach($paketCatering as $paket)
                    <div class="booking-package">

                        @if($paket->kategori && $paket->kategori->foto)
                            <img
                                src="{{ asset('storage/' . $paket->kategori->foto) }}"
                                alt="{{ $paket->nama_paket }}">
                        @else
                            <div class="booking-package-placeholder">
                                ✿
                            </div>
                        @endif

                        <div class="booking-package-info">
                            <h4>{{ $paket->nama_paket }}</h4>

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

            <!-- INFORMASI PELANGGAN -->
            <div class="booking-card">

                <h2 class="booking-section-title">
                    Informasi Pelanggan
                </h2>

                <div class="booking-grid">

                    <div class="booking-field">
                        <label for="nama_pelanggan">
                            Nama Lengkap *
                        </label>

                        <input
                            type="text"
                            id="nama_pelanggan"
                            name="nama_pelanggan"
                            value="{{ old('nama_pelanggan', session('booking.nama_pelanggan')) }}"
                            placeholder="Masukkan nama lengkap"
                            required>

                        @error('nama_pelanggan')
                            <div class="booking-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="booking-field">
                        <label for="nomor_whatsapp">
                            Nomor WhatsApp *
                        </label>

                        <input
                            type="tel"
                            id="nomor_whatsapp"
                            name="nomor_whatsapp"
                            value="{{ old('nomor_whatsapp', session('booking.nomor_whatsapp')) }}"
                            placeholder="Contoh: 081234567890"
                            required>

                        @error('nomor_whatsapp')
                            <div class="booking-error">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>

            <!-- INFORMASI ACARA -->
            <div class="booking-card">

                <h2 class="booking-section-title">
                    Informasi Acara
                </h2>

                <div class="booking-grid">

                    <div class="booking-field">
                        <label for="jenis_acara">
                            Jenis Acara *
                        </label>

                        <select id="jenis_acara" name="jenis_acara" required>
                            <option value="">Pilih jenis acara</option>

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
                                    @selected(old('jenis_acara', session('booking.jenis_acara')) == $jenis)>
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
                            Estimasi Jumlah Tamu *
                        </label>

                        <input
                            type="number"
                            id="jumlah_tamu"
                            name="jumlah_tamu"
                            min="1"
                            value="{{ old('jumlah_tamu', session('booking.jumlah_tamu')) }}"
                            placeholder="Contoh: 100"
                            required>

                        @error('jumlah_tamu')
                            <div class="booking-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="booking-field">
                        <label for="tanggal_acara">
                            Tanggal Acara *
                        </label>

                        <input
                            type="date"
                            id="tanggal_acara"
                            name="tanggal_acara"
                            min="{{ date('Y-m-d') }}"
                            value="{{ old('tanggal_acara', session('booking.tanggal_acara')) }}"
                            required>

                        @error('tanggal_acara')
                            <div class="booking-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="booking-field">
                        <label for="waktu_acara">
                            Waktu Acara *
                        </label>

                        <input
                            type="time"
                            id="waktu_acara"
                            name="waktu_acara"
                            value="{{ old('waktu_acara', session('booking.waktu_acara')) }}"
                            required>

                        @error('waktu_acara')
                            <div class="booking-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="booking-field full">
                        <label for="lokasi_acara">
                            Lokasi Acara *
                        </label>

                        <input
                            type="text"
                            id="lokasi_acara"
                            name="lokasi_acara"
                            value="{{ old('lokasi_acara', session('booking.lokasi_acara')) }}"
                            placeholder="Masukkan alamat atau lokasi acara"
                            required>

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
                            placeholder="Tuliskan kebutuhan khusus atau informasi tambahan jika ada">{{ old('catatan', session('booking.catatan')) }}</textarea>

                        @error('catatan')
                            <div class="booking-error">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>

            <!-- TOMBOL -->
            <div class="booking-actions">

                <a href="{{ route('customer.keranjang') }}"
                   class="booking-back">
                    ← Kembali ke Keranjang
                </a>

                <button type="submit" class="booking-submit">
                    Lanjutkan ke Ringkasan →
                </button>

            </div>

        </form>

    </div>
</div>

@endsection
