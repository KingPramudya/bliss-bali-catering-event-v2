
@extends('layouts.admin')

@section('title', 'Edit Pesanan - Admin Bliss Bali')

@section('content')

@php
    $paketLama = old('paket', $pesanan->detailPesanan->map(function ($detail) {
        return [
            'paket_catering_id' => $detail->paket_catering_id,
            'jumlah' => $detail->jumlah,
        ];
    })->toArray());

    if (empty($paketLama)) {
        $paketLama = [
            ['paket_catering_id' => '', 'jumlah' => 1]
        ];
    }
@endphp

<div class="order-edit-page">

    {{-- HEADER HALAMAN --}}
    <div class="edit-heading">
        <div>
            <div class="edit-breadcrumb">
                <i class="bi bi-grid-1x2"></i>
                <span>Manajemen Pesanan</span>
                <i class="bi bi-chevron-right"></i>
                <span>Edit Pesanan</span>
            </div>

            <h1>Edit Pesanan</h1>
            <p>Perbarui informasi pelanggan, detail acara, dan paket catering.</p>
        </div>

        <a href="{{ route('admin.pesanan.show', $pesanan->id) }}" class="btn-back">
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>
    </div>

    {{-- NOTIFIKASI VALIDASI --}}
    @if ($errors->any())
        <div class="edit-alert">
            <i class="bi bi-exclamation-circle-fill"></i>

            <div>
                <strong>Data belum dapat diperbarui.</strong>
                <p>Silakan periksa kembali informasi berikut:</p>

                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <form action="{{ route('admin.pesanan.update', $pesanan->id) }}"
          method="POST"
          id="form-edit-pesanan">

        @csrf
        @method('PUT')

        <div class="edit-layout">

            {{-- KOLOM FORMULIR --}}
            <div class="edit-main">

                {{-- BAGIAN 1: PELANGGAN --}}
                <section class="form-section">

                    <div class="section-heading">
                        <div class="section-number">01</div>

                        <div>
                            <h4>Informasi Pelanggan</h4>
                            <p>Perbarui identitas pelanggan yang melakukan pemesanan.</p>
                        </div>
                    </div>

                    <div class="form-grid">

                        <div class="form-group">
                            <label for="nama_pelanggan">
                                Nama Pelanggan <span>*</span>
                            </label>

                            <input
                                type="text"
                                id="nama_pelanggan"
                                name="nama_pelanggan"
                                class="form-control-admin"
                                value="{{ old('nama_pelanggan', $pesanan->nama_pelanggan) }}"
                                placeholder="Contoh: I Made Sudarma"
                                maxlength="255"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="no_whatsapp">
                                Nomor WhatsApp <span>*</span>
                            </label>

                            <input
                                type="text"
                                id="no_whatsapp"
                                name="no_whatsapp"
                                class="form-control-admin"
                                value="{{ old('no_whatsapp', $pesanan->no_whatsapp) }}"
                                placeholder="Contoh: 628123456789"
                                maxlength="20"
                                required
                            >

                            <small>
                                <i class="bi bi-whatsapp"></i>
                                Gunakan nomor WhatsApp yang aktif.
                            </small>
                        </div>

                    </div>

                </section>

                {{-- BAGIAN 2: ACARA --}}
                <section class="form-section">

                    <div class="section-heading">
                        <div class="section-number">02</div>

                        <div>
                            <h4>Informasi Acara</h4>
                            <p>Perbarui detail kegiatan yang akan diselenggarakan.</p>
                        </div>
                    </div>

                    <div class="form-grid">

                        <div class="form-group">
                            <label for="jenis_acara">
                                Jenis Acara <span>*</span>
                            </label>

                            <select
                                name="jenis_acara"
                                id="jenis_acara"
                                class="form-control-admin"
                                required
                            >
                                <option value="">Pilih jenis acara</option>

                                @foreach ([
                                    'Pernikahan',
                                    'Upacara Adat Bali',
                                    'Acara Keluarga',
                                    'Pembukaan Bisnis',
                                    'Acara Kampus',
                                    'Acara Pemerintahan',
                                    'Acara Perusahaan',
                                    'Acara Lainnya'
                                ] as $jenis)
                                    <option
                                        value="{{ $jenis }}"
                                        {{ old('jenis_acara', $pesanan->jenis_acara) == $jenis ? 'selected' : '' }}
                                    >
                                        {{ $jenis }}
                                    </option>
                                @endforeach

                                @if (!in_array($pesanan->jenis_acara, [
                                    'Pernikahan',
                                    'Upacara Adat Bali',
                                    'Acara Keluarga',
                                    'Pembukaan Bisnis',
                                    'Acara Kampus',
                                    'Acara Pemerintahan',
                                    'Acara Perusahaan',
                                    'Acara Lainnya'
                                ]))
                                    <option value="{{ $pesanan->jenis_acara }}"
                                        selected>
                                        {{ $pesanan->jenis_acara }}
                                    </option>
                                @endif

                            </select>
                        </div>

                        <div class="form-group">
                            <label for="tanggal_acara">
                                Tanggal Acara <span>*</span>
                            </label>

                            <input
                                type="date"
                                name="tanggal_acara"
                                id="tanggal_acara"
                                class="form-control-admin"
                                value="{{ old('tanggal_acara', $pesanan->tanggal_acara->format('Y-m-d')) }}"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="waktu_acara">
                                Waktu Acara
                            </label>

                            <input
                                type="time"
                                name="waktu_acara"
                                id="waktu_acara"
                                class="form-control-admin"
                                value="{{ old('waktu_acara', $pesanan->waktu_acara ? \Carbon\Carbon::parse($pesanan->waktu_acara)->format('H:i') : '') }}"
                            >

                            <small>Opsional, isi jika waktu acara sudah ditentukan.</small>
                        </div>

                        <div class="form-group">
                            <label for="jumlah_tamu">
                                Jumlah Tamu <span>*</span>
                            </label>

                            <input
                                type="number"
                                name="jumlah_tamu"
                                id="jumlah_tamu"
                                class="form-control-admin"
                                value="{{ old('jumlah_tamu', $pesanan->jumlah_tamu) }}"
                                min="1"
                                placeholder="Contoh: 100"
                                required
                            >
                        </div>

                        <div class="form-group full-width">
                            <label for="lokasi_acara">
                                Lokasi Acara <span>*</span>
                            </label>

                            <textarea
                                name="lokasi_acara"
                                id="lokasi_acara"
                                class="form-control-admin"
                                rows="3"
                                placeholder="Masukkan alamat lengkap lokasi acara..."
                                required
                            >{{ old('lokasi_acara', $pesanan->lokasi_acara) }}</textarea>
                        </div>

                        <div class="form-group full-width">
                            <label for="catatan">
                                Catatan Tambahan
                            </label>

                            <textarea
                                name="catatan"
                                id="catatan"
                                class="form-control-admin"
                                rows="3"
                                placeholder="Masukkan permintaan khusus atau catatan dari pelanggan..."
                            >{{ old('catatan', $pesanan->catatan) }}</textarea>
                        </div>

                    </div>

                </section>

                {{-- BAGIAN 3: STATUS PESANAN --}}
                <section class="form-section">

                    <div class="section-heading">
                        <div class="section-number">03</div>

                        <div>
                            <h4>Status Pesanan</h4>
                            <p>Perbarui perkembangan status pesanan pelanggan.</p>
                        </div>
                    </div>

                    <div class="form-grid">

                        <div class="form-group full-width">
                            <label for="status">
                                Pilih Status <span>*</span>
                            </label>

                            <select
                                name="status"
                                id="status"
                                class="form-control-admin"
                                required
                            >
                                <option value="menunggu_konfirmasi"
                                    {{ old('status', $pesanan->status) == 'menunggu_konfirmasi' ? 'selected' : '' }}>
                                    Menunggu Konfirmasi
                                </option>

                                <option value="dikonfirmasi"
                                    {{ old('status', $pesanan->status) == 'dikonfirmasi' ? 'selected' : '' }}>
                                    Dikonfirmasi
                                </option>

                                <option value="ditolak"
                                    {{ old('status', $pesanan->status) == 'ditolak' ? 'selected' : '' }}>
                                    Ditolak
                                </option>

                                <option value="dibatalkan"
                                    {{ old('status', $pesanan->status) == 'dibatalkan' ? 'selected' : '' }}>
                                    Dibatalkan
                                </option>

                                <option value="selesai"
                                    {{ old('status', $pesanan->status) == 'selesai' ? 'selected' : '' }}>
                                    Selesai
                                </option>
                            </select>

                            <small>
                                Pastikan status sesuai dengan perkembangan pesanan sebenarnya.
                            </small>
                        </div>

                    </div>

                </section>

                {{-- BAGIAN 4: PAKET CATERING --}}
                <section class="form-section">

                    <div class="section-heading section-heading-between">

                        <div class="section-title-group">
                            <div class="section-number">04</div>

                            <div>
                                <h4>Paket Catering</h4>
                                <p>Perbarui paket yang dipesan beserta jumlahnya.</p>
                            </div>
                        </div>

                        <span class="required-label">* Wajib diisi</span>

                    </div>

                    @if ($paket->isEmpty())

                        <div class="package-empty">
                            <i class="bi bi-box-seam"></i>

                            <div>
                                <strong>Belum ada paket catering tersedia.</strong>
                                <p>Tambahkan atau aktifkan paket catering terlebih dahulu melalui Pengelolaan Produk.</p>
                            </div>
                        </div>

                    @else

                        <div id="daftar-paket">

                            @foreach ($paketLama as $index => $item)

                                <div class="package-row">

                                    <div class="package-field">
                                        <label>
                                            Pilih Paket <span>*</span>
                                        </label>

                                        <select
                                            name="paket[{{ $index }}][paket_catering_id]"
                                            class="form-control-admin select-paket"
                                            required
                                        >
                                            <option value="">Pilih paket catering</option>

                                            @foreach ($paket as $dataPaket)
                                                <option
                                                    value="{{ $dataPaket->id }}"
                                                    {{ ($item['paket_catering_id'] ?? '') == $dataPaket->id ? 'selected' : '' }}
                                                >
                                                    {{ $dataPaket->nama_paket }}
                                                </option>
                                            @endforeach

                                        </select>
                                    </div>

                                    <div class="quantity-field">
                                        <label>
                                            Jumlah <span>*</span>
                                        </label>

                                        <input
                                            type="number"
                                            name="paket[{{ $index }}][jumlah]"
                                            class="form-control-admin"
                                            min="1"
                                            value="{{ $item['jumlah'] ?? 1 }}"
                                            required
                                        >
                                    </div>

                                    <button
                                        type="button"
                                        class="remove-package"
                                        title="Hapus paket"
                                        {{ count($paketLama) === 1 ? 'disabled' : '' }}
                                    >
                                        <i class="bi bi-trash"></i>
                                    </button>

                                </div>

                            @endforeach

                        </div>

                        <button type="button" id="tambah-paket" class="btn-add-package">
                            <i class="bi bi-plus-circle"></i>
                            Tambah Paket
                        </button>

                    @endif

                </section>

            </div>

            {{-- KOLOM INFORMASI SAMPING --}}
            <aside class="edit-sidebar">

                <div class="summary-card">

                    <div class="summary-icon">
                        <i class="bi bi-receipt"></i>
                    </div>

                    <h4>Ringkasan Pesanan</h4>

                    <p>
                        Periksa kembali informasi pesanan sebelum menyimpan perubahan.
                    </p>

                    <div class="summary-divider"></div>

                    <div class="summary-item">
                        <span>Kode Pesanan</span>
                        <strong>{{ $pesanan->kode_pesanan }}</strong>
                    </div>

                    <div class="summary-item">
                        <span>Nama Pelanggan</span>
                        <strong id="summary-nama">Belum diisi</strong>
                    </div>

                    <div class="summary-item">
                        <span>Jenis Acara</span>
                        <strong id="summary-acara">Belum dipilih</strong>
                    </div>

                    <div class="summary-item">
                        <span>Tanggal Acara</span>
                        <strong id="summary-tanggal">Belum dipilih</strong>
                    </div>

                    <div class="summary-item">
                        <span>Jumlah Tamu</span>
                        <strong id="summary-tamu">0 orang</strong>
                    </div>

                    <div class="summary-item">
                        <span>Status Pesanan</span>
                        <strong id="summary-status">Belum dipilih</strong>
                    </div>

                    <div class="summary-item">
                        <span>Jenis Paket</span>
                        <strong id="summary-paket">0 jenis paket</strong>
                    </div>

                    <div class="summary-divider"></div>

                    <div class="summary-note">
                        <i class="bi bi-info-circle"></i>

                        <span>
                            Kode pesanan tetap sama meskipun informasi pesanan diperbarui.
                        </span>
                    </div>

                </div>

                <div class="summary-help">
                    <i class="bi bi-shield-check"></i>

                    <div>
                        <strong>Periksa kembali data</strong>
                        <p>
                            Pastikan nomor WhatsApp, tanggal acara, status, dan paket sudah benar sebelum menyimpan.
                        </p>
                    </div>
                </div>

            </aside>

        </div>

        {{-- FOOTER FORM --}}
        <div class="form-footer">

            <a href="{{ route('admin.pesanan.show', $pesanan->id) }}"
               class="btn-cancel">
                Batal
            </a>

            <button
                type="submit"
                class="btn-save"
                {{ $paket->isEmpty() ? 'disabled' : '' }}
            >
                <i class="bi bi-check-lg"></i>
                Simpan Perubahan
            </button>

        </div>

    </form>

</div>

@endsection

@push('styles')
<style>

/* =====================================
   BASE
===================================== */

.order-edit-page {
    width: 100%;
    color: #344A40;
    font-family: 'Poppins', sans-serif;
}

/* =====================================
   PAGE HEADER
===================================== */

.edit-heading {
    position: sticky;
    top: 0;
    z-index: 100;
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    flex-wrap: wrap;
    gap: 18px;
    margin: 0 0 25px;
    padding: 16px 0;
    background: #FDF5E8;
    border-bottom: 1px solid #E8E0D2;
}

.edit-breadcrumb {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 11px;
    color: #89938B;
    font-size: 10px;
}

.edit-breadcrumb i {
    font-size: 11px;
}

.edit-heading h1 {
    margin: 0;
    color: #344A40;
    font-family: 'Poppins', sans-serif;
    font-size: 25px;
    font-weight: 700;
    letter-spacing: -.5px;
}

.edit-heading p {
    margin: 6px 0 0;
    color: #7B867D;
    font-size: 12px;
}

.btn-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 9px 14px;
    color: #52695B;
    background: #FFFFFF;
    border: 1px solid #DDE5DE;
    border-radius: 7px;
    font-size: 11px;
    font-weight: 600;
    text-decoration: none;
    transition: .2s;
}

.btn-back:hover {
    color: #FFFFFF;
    background: #52695B;
    border-color: #52695B;
}

/* =====================================
   ALERT
===================================== */

.edit-alert {
    display: flex;
    gap: 12px;
    padding: 14px 16px;
    margin-bottom: 20px;
    color: #A33B46;
    background: #FBEDEE;
    border: 1px solid #F0D5D8;
    border-radius: 8px;
    font-size: 11px;
}

.edit-alert > i {
    font-size: 17px;
}

.edit-alert p {
    margin: 4px 0;
}

.edit-alert ul {
    padding-left: 18px;
    margin-bottom: 0;
}

/* =====================================
   MAIN LAYOUT
===================================== */

.edit-layout {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 275px;
    align-items: start;
    gap: 20px;
}

.edit-main {
    display: flex;
    flex-direction: column;
    gap: 17px;
    min-width: 0;
}

/* =====================================
   FORM SECTION
===================================== */

.form-section {
    padding: 23px;
    background: #FFFFFF;
    border: 1px solid #E5EAE5;
    border-radius: 9px;
    box-shadow: 0 2px 8px rgba(43, 62, 49, .025);
}

.section-heading {
    display: flex;
    align-items: center;
    gap: 13px;
    margin-bottom: 22px;
}

.section-number {
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    color: #52695B;
    background: #EAF0EB;
    border-radius: 8px;
    font-size: 11px;
    font-weight: 700;
}

.section-heading h4 {
    margin: 0;
    color: #344A40;
    font-family: 'Poppins', sans-serif;
    font-size: 14px;
    font-weight: 700;
}

.section-heading p {
    margin: 4px 0 0;
    color: #89938B;
    font-size: 10px;
}

.section-heading-between {
    justify-content: space-between;
    align-items: center;
}

.section-title-group {
    display: flex;
    align-items: center;
    gap: 13px;
}

.required-label {
    color: #89938B;
    font-size: 9px;
}

/* =====================================
   FORM INPUT
===================================== */

.form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 17px 16px;
}

.form-group {
    min-width: 0;
}

.form-group.full-width {
    grid-column: 1 / -1;
}

.form-group label,
.package-field label,
.quantity-field label {
    display: block;
    margin-bottom: 7px;
    color: #46584C;
    font-size: 11px;
    font-weight: 600;
}

.form-group label span,
.package-field label span,
.quantity-field label span {
    color: #B45B4F;
}

.form-control-admin {
    width: 100%;
    min-height: 41px;
    padding: 10px 12px;
    color: #344A40;
    background: #FFFFFF;
    border: 1px solid #DDE5DE;
    border-radius: 6px;
    outline: none;
    font-family: 'Poppins', sans-serif;
    font-size: 11px;
    transition: .2s;
}

.form-control-admin::placeholder {
    color: #A6AEA7;
    font-size: 10px;
}

.form-control-admin:focus {
    border-color: #718D79;
    box-shadow: 0 0 0 3px rgba(82, 105, 91, .09);
}

textarea.form-control-admin {
    min-height: 85px;
    resize: vertical;
}

.form-group small {
    display: block;
    margin-top: 6px;
    color: #929C94;
    font-size: 9px;
}

.form-group small i {
    color: #4B9B6C;
}

/* =====================================
   PACKAGE SECTION
===================================== */

.package-row {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 105px 38px;
    align-items: end;
    gap: 12px;
    padding: 15px;
    margin-bottom: 12px;
    background: #F8FAF8;
    border: 1px solid #E7ECE7;
    border-radius: 7px;
}

.package-field,
.quantity-field {
    min-width: 0;
}

.package-row .form-control-admin {
    background: #FFFFFF;
}

.remove-package {
    width: 38px;
    height: 41px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #B23B3B;
    background: #FBEAEA;
    border: 1px solid #F2D5D5;
    border-radius: 6px;
    cursor: pointer;
    transition: .2s;
}

.remove-package:hover:not(:disabled) {
    color: #FFFFFF;
    background: #B23B3B;
}

.remove-package:disabled {
    opacity: .4;
    cursor: not-allowed;
}

.btn-add-package {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 9px 13px;
    color: #52695B;
    background: #EDF3EE;
    border: 1px solid #D8E5DA;
    border-radius: 6px;
    font-family: 'Poppins', sans-serif;
    font-size: 10px;
    font-weight: 600;
    cursor: pointer;
    transition: .2s;
}

.btn-add-package:hover {
    color: #FFFFFF;
    background: #52695B;
    border-color: #52695B;
}

.package-empty {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 15px;
    color: #956C20;
    background: #FFF7E8;
    border: 1px solid #F1E2BB;
    border-radius: 7px;
}

.package-empty > i {
    font-size: 19px;
}

.package-empty strong {
    font-size: 11px;
}

.package-empty p {
    margin: 5px 0 0;
    font-size: 10px;
}

/* =====================================
   SUMMARY SIDEBAR
===================================== */

.edit-sidebar {
    position: sticky;
    top: 120px;
    display: flex;
    flex-direction: column;
    gap: 13px;
}

.summary-card {
    padding: 20px;
    background: #FFFFFF;
    border: 1px solid #E5EAE5;
    border-radius: 9px;
    box-shadow: 0 2px 8px rgba(43, 62, 49, .025);
}

.summary-icon {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 14px;
    color: #52695B;
    background: #EAF0EB;
    border-radius: 8px;
    font-size: 18px;
}

.summary-card h4 {
    margin: 0;
    color: #344A40;
    font-size: 14px;
    font-weight: 700;
}

.summary-card > p {
    margin: 7px 0 17px;
    color: #89938B;
    font-size: 10px;
    line-height: 1.7;
}

.summary-divider {
    height: 1px;
    margin: 14px 0;
    background: #E9EDE9;
}

.summary-item {
    display: flex;
    flex-direction: column;
    gap: 4px;
    margin-bottom: 13px;
}

.summary-item span {
    color: #929C94;
    font-size: 9px;
}

.summary-item strong {
    overflow-wrap: anywhere;
    color: #46584C;
    font-size: 10px;
    font-weight: 600;
}

.summary-note {
    display: flex;
    align-items: flex-start;
    gap: 8px;
    color: #956C20;
    font-size: 9px;
    line-height: 1.7;
}

.summary-note i {
    margin-top: 2px;
    font-size: 13px;
}

.summary-help {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 14px;
    color: #52695B;
    background: #EDF3EE;
    border: 1px solid #DCE8DE;
    border-radius: 8px;
}

.summary-help > i {
    font-size: 17px;
}

.summary-help strong {
    display: block;
    margin-bottom: 4px;
    font-size: 10px;
}

.summary-help p {
    margin: 0;
    color: #718176;
    font-size: 9px;
    line-height: 1.7;
}

/* =====================================
   FORM FOOTER
===================================== */

.form-footer {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 10px;
    margin-top: 20px;
    padding: 17px 20px;
    background: #FFFFFF;
    border: 1px solid #E5EAE5;
    border-radius: 9px;
}

.btn-cancel,
.btn-save {
    min-height: 39px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 9px 17px;
    border-radius: 6px;
    font-family: 'Poppins', sans-serif;
    font-size: 11px;
    font-weight: 600;
    text-decoration: none;
    transition: .2s;
}

.btn-cancel {
    color: #69766D;
    background: #FFFFFF;
    border: 1px solid #DDE5DE;
}

.btn-cancel:hover {
    color: #344A40;
    background: #F4F7F4;
}

.btn-save {
    color: #FFFFFF;
    background: #52695B;
    border: 1px solid #52695B;
    cursor: pointer;
}

.btn-save:hover:not(:disabled) {
    background: #344A40;
    border-color: #344A40;
}

.btn-save:disabled {
    opacity: .5;
    cursor: not-allowed;
}

/* =====================================
   RESPONSIVE
===================================== */

@media (max-width: 1100px) {
    .edit-layout {
        grid-template-columns: minmax(0, 1fr) 245px;
        gap: 14px;
    }

    .form-section {
        padding: 18px;
    }
}

@media (max-width: 850px) {
    .edit-layout {
        grid-template-columns: 1fr;
    }

    .edit-sidebar {
        position: static;
        display: grid;
        grid-template-columns: 1fr 1fr;
    }
}

@media (max-width: 600px) {
    .edit-heading {
        align-items: flex-start;
        flex-direction: column;
    }

    .form-grid {
        grid-template-columns: 1fr;
    }

    .form-group.full-width {
        grid-column: auto;
    }

    .package-row {
        grid-template-columns: minmax(0, 1fr) 85px 35px;
        gap: 7px;
        padding: 10px;
    }

    .remove-package {
        width: 35px;
    }

    .edit-sidebar {
        grid-template-columns: 1fr;
    }

    .form-footer {
        justify-content: stretch;
    }

    .form-footer > * {
        flex: 1;
    }
}

</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const daftarPaket = document.getElementById('daftar-paket');
    const tombolTambah = document.getElementById('tambah-paket');

    const dataPaket = @json(
        $paket->map(function ($item) {
            return [
                'id' => $item->id,
                'nama' => $item->nama_paket,
            ];
        })->values()
    );

    let nomorPaket = {{ count($paketLama) }};

    function isiPilihanPaket(select) {
        dataPaket.forEach(function (paket) {
            const option = new Option(paket.nama, paket.id);
            select.add(option);
        });
    }

    // TAMBAH BARIS PAKET
    if (tombolTambah && daftarPaket) {
        tombolTambah.addEventListener('click', function () {

            const baris = document.createElement('div');
            baris.className = 'package-row';

            const kolomPaket = document.createElement('div');
            kolomPaket.className = 'package-field';

            const labelPaket = document.createElement('label');
            labelPaket.innerHTML = 'Pilih Paket <span>*</span>';

            const select = document.createElement('select');
            select.name = `paket[${nomorPaket}][paket_catering_id]`;
            select.className = 'form-control-admin select-paket';
            select.required = true;

            select.add(new Option('Pilih paket catering', ''));
            isiPilihanPaket(select);

            kolomPaket.appendChild(labelPaket);
            kolomPaket.appendChild(select);

            const kolomJumlah = document.createElement('div');
            kolomJumlah.className = 'quantity-field';

            const labelJumlah = document.createElement('label');
            labelJumlah.innerHTML = 'Jumlah <span>*</span>';

            const inputJumlah = document.createElement('input');
            inputJumlah.type = 'number';
            inputJumlah.name = `paket[${nomorPaket}][jumlah]`;
            inputJumlah.className = 'form-control-admin';
            inputJumlah.min = '1';
            inputJumlah.value = '1';
            inputJumlah.required = true;

            kolomJumlah.appendChild(labelJumlah);
            kolomJumlah.appendChild(inputJumlah);

            const tombolHapus = document.createElement('button');
            tombolHapus.type = 'button';
            tombolHapus.className = 'remove-package';
            tombolHapus.title = 'Hapus paket';
            tombolHapus.innerHTML = '<i class="bi bi-trash"></i>';

            baris.appendChild(kolomPaket);
            baris.appendChild(kolomJumlah);
            baris.appendChild(tombolHapus);

            daftarPaket.appendChild(baris);

            nomorPaket++;

            perbaruiTombolHapus();
            perbaruiRingkasan();
        });
    }

    // HAPUS BARIS PAKET
    if (daftarPaket) {
        daftarPaket.addEventListener('click', function (event) {

            const tombol = event.target.closest('.remove-package');

            if (!tombol || tombol.disabled) {
                return;
            }

            const baris = tombol.closest('.package-row');

            if (baris) {
                baris.remove();
            }

            perbaruiTombolHapus();
            perbaruiRingkasan();
        });

        daftarPaket.addEventListener('change', perbaruiRingkasan);
        daftarPaket.addEventListener('input', perbaruiRingkasan);
    }

    // MEMPERBARUI TOMBOL HAPUS
    function perbaruiTombolHapus() {

        if (!daftarPaket) {
            return;
        }

        const semuaBaris = daftarPaket.querySelectorAll('.package-row');

        semuaBaris.forEach(function (baris) {
            const tombol = baris.querySelector('.remove-package');

            if (tombol) {
                tombol.disabled = semuaBaris.length === 1;
            }
        });
    }

    // FORMAT TANGGAL
    function formatTanggal(tanggal) {

        if (!tanggal) {
            return 'Belum dipilih';
        }

        const bagian = tanggal.split('-');

        if (bagian.length !== 3) {
            return 'Belum dipilih';
        }

        return `${bagian[2]}-${bagian[1]}-${bagian[0]}`;
    }

    // MEMPERBARUI RINGKASAN
    function perbaruiRingkasan() {

        const nama = document.getElementById('nama_pelanggan').value;
        const acara = document.getElementById('jenis_acara').value;
        const tanggal = document.getElementById('tanggal_acara').value;
        const tamu = document.getElementById('jumlah_tamu').value;

        const statusElement = document.getElementById('status');
        const status = statusElement.options[statusElement.selectedIndex].text;

        const jumlahBaris = daftarPaket
            ? daftarPaket.querySelectorAll('.package-row').length
            : 0;

        document.getElementById('summary-nama').textContent =
            nama.trim() || 'Belum diisi';

        document.getElementById('summary-acara').textContent =
            acara || 'Belum dipilih';

        document.getElementById('summary-tanggal').textContent =
            formatTanggal(tanggal);

        document.getElementById('summary-tamu').textContent =
            tamu ? `${tamu} orang` : '0 orang';

        document.getElementById('summary-status').textContent =
            status || 'Belum dipilih';

        document.getElementById('summary-paket').textContent =
            `${jumlahBaris} jenis paket`;
    }

    // INPUT YANG MEMPERBARUI RINGKASAN
    [
        'nama_pelanggan',
        'jenis_acara',
        'tanggal_acara',
        'jumlah_tamu',
        'status'
    ].forEach(function (id) {

        const input = document.getElementById(id);

        if (input) {
            input.addEventListener('input', perbaruiRingkasan);
            input.addEventListener('change', perbaruiRingkasan);
        }

    });

    // INISIALISASI
    perbaruiTombolHapus();
    perbaruiRingkasan();

});
</script>
@endpush
