
@extends('layouts.admin')

@section('title', 'Detail Pesanan - Admin Bliss Bali')

@section('content')

@php
    $statusLabels = [
        'menunggu_konfirmasi' => 'Menunggu Konfirmasi',
        'dikonfirmasi' => 'Dikonfirmasi',
        'ditolak' => 'Ditolak',
        'dibatalkan' => 'Dibatalkan',
        'selesai' => 'Selesai',
    ];

    $statusLabel = $statusLabels[$pesanan->status]
        ?? ucfirst(str_replace('_', ' ', $pesanan->status));

    $statusClasses = [
        'menunggu_konfirmasi' => 'status-warning',
        'dikonfirmasi' => 'status-success',
        'ditolak' => 'status-danger',
        'dibatalkan' => 'status-secondary',
        'selesai' => 'status-primary',
    ];

    $statusClass = $statusClasses[$pesanan->status] ?? 'status-secondary';

    $totalJenisPaket = $pesanan->detailPesanan->count();
    $totalPaket = $pesanan->detailPesanan->sum('jumlah');
@endphp

<div class="order-show-page">

    {{-- HEADER HALAMAN --}}
    <div class="show-heading">
        <div>
            <div class="show-breadcrumb">
                <i class="bi bi-grid-1x2"></i>
                <span>Manajemen Pesanan</span>
                <i class="bi bi-chevron-right"></i>
                <span>Detail Pesanan</span>
            </div>

            <h1>Detail Pesanan</h1>
            <p>Informasi lengkap pesanan pelanggan Bliss Bali Catering & Event.</p>
        </div>

        <a href="{{ route('admin.pesanan.index') }}" class="btn-back">
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>
    </div>

    <div class="show-layout">

        {{-- KOLOM UTAMA --}}
        <div class="show-main">

            {{-- STATUS PESANAN --}}
            <section class="detail-section">

                <div class="section-heading">
                    <div class="section-number">
                        <i class="bi bi-clipboard-check"></i>
                    </div>

                    <div>
                        <h4>Status Pesanan</h4>
                        <p>Status terkini pesanan pelanggan.</p>
                    </div>
                </div>

                <div class="status-panel">
                    <div>
                        <span class="detail-label">Status Saat Ini</span>
                        <strong class="status-name">{{ $statusLabel }}</strong>
                    </div>

                    <span class="status-badge {{ $statusClass }}">
                        {{ $statusLabel }}
                    </span>
                </div>

            </section>

            {{-- INFORMASI PELANGGAN --}}
            <section class="detail-section">

                <div class="section-heading">
                    <div class="section-number">01</div>

                    <div>
                        <h4>Informasi Pelanggan</h4>
                        <p>Identitas pelanggan yang melakukan pemesanan.</p>
                    </div>
                </div>

                <div class="detail-grid">

                    <div class="detail-item">
                        <span class="detail-label">Nama Pelanggan</span>
                        <strong class="detail-value">
                            {{ $pesanan->nama_pelanggan }}
                        </strong>
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">Nomor WhatsApp</span>
                        <strong class="detail-value">
                            {{ $pesanan->no_whatsapp }}
                        </strong>
                    </div>

                </div>

            </section>

            {{-- INFORMASI ACARA --}}
            <section class="detail-section">

                <div class="section-heading">
                    <div class="section-number">02</div>

                    <div>
                        <h4>Informasi Acara</h4>
                        <p>Detail kegiatan yang akan diselenggarakan.</p>
                    </div>
                </div>

                <div class="detail-grid">

                    <div class="detail-item">
                        <span class="detail-label">Jenis Acara</span>
                        <strong class="detail-value">
                            {{ $pesanan->jenis_acara }}
                        </strong>
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">Tanggal Acara</span>
                        <strong class="detail-value">
                            {{ $pesanan->tanggal_acara->format('d F Y') }}
                        </strong>
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">Waktu Acara</span>
                        <strong class="detail-value">
                            {{ $pesanan->waktu_acara
                                ? \Carbon\Carbon::parse($pesanan->waktu_acara)->format('H:i')
                                : 'Belum ditentukan' }}
                        </strong>
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">Jumlah Tamu</span>
                        <strong class="detail-value">
                            {{ number_format($pesanan->jumlah_tamu, 0, ',', '.') }} orang
                        </strong>
                    </div>

                    <div class="detail-item full-width">
                        <span class="detail-label">Lokasi Acara</span>
                        <strong class="detail-value">
                            {{ $pesanan->lokasi_acara }}
                        </strong>
                    </div>

                    <div class="detail-item full-width">
                        <span class="detail-label">Catatan Tambahan</span>
                        <strong class="detail-value">
                            {{ $pesanan->catatan ?: 'Tidak ada catatan tambahan.' }}
                        </strong>
                    </div>

                </div>

            </section>

            {{-- PAKET CATERING --}}
            <section class="detail-section">

                <div class="section-heading">
                    <div class="section-number">03</div>

                    <div>
                        <h4>Paket Catering</h4>
                        <p>Daftar paket catering yang dipesan pelanggan.</p>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="detail-table">
                        <thead>
                            <tr>
                                <th width="10%">No.</th>
                                <th>Nama Paket</th>
                                <th width="25%">Jumlah</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($pesanan->detailPesanan as $index => $detail)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <strong>{{ $detail->nama_paket }}</strong>
                                    </td>
                                    <td>{{ $detail->jumlah }} paket</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="empty-table">
                                        Belum ada detail paket.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                        <tfoot>
                            <tr>
                                <th colspan="2">Total Paket</th>
                                <th>{{ $totalPaket }} paket</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

            </section>

            {{-- INFORMASI PENCATATAN --}}
            <section class="detail-section">

                <div class="section-heading">
                    <div class="section-number">04</div>

                    <div>
                        <h4>Informasi Pencatatan</h4>
                        <p>Riwayat pencatatan dan pembaruan data pesanan.</p>
                    </div>
                </div>

                <div class="detail-grid">

                    <div class="detail-item">
                        <span class="detail-label">Dibuat Pada</span>
                        <strong class="detail-value">
                            {{ $pesanan->created_at->format('d-m-Y H:i') }}
                        </strong>
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">Terakhir Diperbarui</span>
                        <strong class="detail-value">
                            {{ $pesanan->updated_at->format('d-m-Y H:i') }}
                        </strong>
                    </div>

                </div>

            </section>

        </div>

        {{-- SIDEBAR RINGKASAN --}}
        <aside class="show-sidebar">

            <div class="summary-card">

                <div class="summary-icon">
                    <i class="bi bi-receipt"></i>
                </div>

                <h4>Ringkasan Pesanan</h4>

                <p>
                    Informasi singkat mengenai pesanan pelanggan Bliss Bali.
                </p>

                <div class="summary-divider"></div>

                <div class="summary-item">
                    <span>Kode Pesanan</span>
                    <strong>{{ $pesanan->kode_pesanan }}</strong>
                </div>

                <div class="summary-item">
                    <span>Nama Pelanggan</span>
                    <strong>{{ $pesanan->nama_pelanggan }}</strong>
                </div>

                <div class="summary-item">
                    <span>Jenis Acara</span>
                    <strong>{{ $pesanan->jenis_acara }}</strong>
                </div>

                <div class="summary-item">
                    <span>Tanggal Acara</span>
                    <strong>{{ $pesanan->tanggal_acara->format('d-m-Y') }}</strong>
                </div>

                <div class="summary-item">
                    <span>Jumlah Tamu</span>
                    <strong>
                        {{ number_format($pesanan->jumlah_tamu, 0, ',', '.') }} orang
                    </strong>
                </div>

                <div class="summary-item">
                    <span>Jenis Paket</span>
                    <strong>{{ $totalJenisPaket }} jenis paket</strong>
                </div>

                <div class="summary-item">
                    <span>Total Paket</span>
                    <strong>{{ $totalPaket }} paket</strong>
                </div>

                <div class="summary-divider"></div>

                <div class="summary-note">
                    <i class="bi bi-info-circle"></i>
                    <span>
                        Kode pesanan merupakan identitas pencatatan dan bukan bukti pembayaran.
                    </span>
                </div>

                <a href="{{ route('admin.pesanan.edit', $pesanan->id) }}"
                   class="btn-edit">
                    <i class="bi bi-pencil-square"></i>
                    Edit Pesanan
                </a>

            </div>

            <div class="summary-help">
                <i class="bi bi-shield-check"></i>

                <div>
                    <strong>Informasi Pesanan</strong>
                    <p>
                        Periksa kembali data pelanggan, jadwal acara, dan paket catering sebelum melakukan konfirmasi.
                    </p>
                </div>
            </div>

        </aside>

    </div>

    {{-- TOMBOL DOKUMEN --}}
    <div class="show-footer">

        <a href="{{ route('admin.pesanan.pdf', $pesanan->id) }}"
           class="btn-pdf">
            <i class="bi bi-file-earmark-pdf"></i>
            Download PDF
        </a>

        <a href="{{ route('admin.pesanan.whatsapp', $pesanan->id) }}"
           class="btn-whatsapp"
           target="_blank"
           rel="noopener noreferrer">
            <i class="bi bi-whatsapp"></i>
            Kirim WhatsApp
        </a>

    </div>

</div>

@endsection

@push('styles')
<style>

/* =====================================
   BASE
===================================== */

.order-show-page {
    width: 100%;
    color: #344A40;
    font-family: 'Poppins', sans-serif;
}

/* =====================================
   PAGE HEADER
===================================== */

.show-heading {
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

.show-breadcrumb {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 11px;
    color: #89938B;
    font-size: 10px;
}

.show-breadcrumb i {
    font-size: 11px;
}

.show-heading h1 {
    margin: 0;
    color: #344A40;
    font-family: 'Poppins', sans-serif;
    font-size: 25px;
    font-weight: 700;
    letter-spacing: -.5px;
}

.show-heading p {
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
   MAIN LAYOUT
===================================== */

.show-layout {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 275px;
    align-items: start;
    gap: 20px;
}

.show-main {
    display: flex;
    flex-direction: column;
    gap: 17px;
    min-width: 0;
}

/* =====================================
   DETAIL SECTION
===================================== */

.detail-section {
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

/* =====================================
   DETAIL INFORMATION
===================================== */

.detail-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 21px 16px;
}

.detail-item {
    min-width: 0;
}

.detail-item.full-width {
    grid-column: 1 / -1;
}

.detail-label {
    display: block;
    margin-bottom: 6px;
    color: #929C94;
    font-size: 10px;
}

.detail-value {
    display: block;
    color: #46584C;
    font-size: 11px;
    font-weight: 600;
    line-height: 1.8;
    overflow-wrap: anywhere;
}

/* =====================================
   STATUS
===================================== */

.status-panel {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    padding: 17px;
    background: #F8FAF8;
    border: 1px solid #E7ECE7;
    border-radius: 7px;
}

.status-name {
    display: block;
    color: #344A40;
    font-size: 14px;
    font-weight: 700;
}

.status-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 7px 12px;
    border-radius: 6px;
    font-size: 10px;
    font-weight: 700;
}

.status-warning {
    color: #956C20;
    background: #FFF4D9;
}

.status-success {
    color: #39734D;
    background: #E6F2E8;
}

.status-danger {
    color: #A33B46;
    background: #FBEDEE;
}

.status-secondary {
    color: #69766D;
    background: #EDF0ED;
}

.status-primary {
    color: #3D628C;
    background: #E9F0F9;
}

/* =====================================
   PACKAGE TABLE
===================================== */

.detail-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    color: #46584C;
    font-size: 11px;
    overflow: hidden;
    border: 1px solid #E5EAE5;
    border-radius: 7px;
}

.detail-table th {
    padding: 13px;
    color: #52695B;
    background: #F0F4F0;
    font-size: 10px;
    font-weight: 700;
    text-align: left;
    border-bottom: 1px solid #E5EAE5;
}

.detail-table td {
    padding: 14px 13px;
    background: #FFFFFF;
    border-bottom: 1px solid #EDF0ED;
}

.detail-table tbody tr:last-child td {
    border-bottom: none;
}

.detail-table tfoot th {
    padding: 13px;
    color: #344A40;
    background: #F0F4F0;
    border-top: 1px solid #E5EAE5;
}

.detail-table .empty-table {
    padding: 25px;
    color: #89938B;
    text-align: center;
}

.detail-table td strong {
    font-weight: 600;
}

/* =====================================
   SUMMARY SIDEBAR
===================================== */

.show-sidebar {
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

.btn-edit {
    width: 100%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    margin-top: 17px;
    padding: 10px 14px;
    color: #FFFFFF;
    background: #52695B;
    border: 1px solid #52695B;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 600;
    text-decoration: none;
    transition: .2s;
}

.btn-edit:hover {
    color: #FFFFFF;
    background: #344A40;
    border-color: #344A40;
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
   FOOTER ACTIONS
===================================== */

.show-footer {
    display: flex;
    justify-content: flex-end;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 20px;
    padding: 17px 20px;
    background: #FFFFFF;
    border: 1px solid #E5EAE5;
    border-radius: 9px;
}

.btn-pdf,
.btn-whatsapp {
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

.btn-pdf {
    color: #52695B;
    background: #EDF3EE;
    border: 1px solid #D8E5DA;
}

.btn-pdf:hover {
    color: #FFFFFF;
    background: #52695B;
    border-color: #52695B;
}

.btn-whatsapp {
    color: #FFFFFF;
    background: #4B9B6C;
    border: 1px solid #4B9B6C;
}

.btn-whatsapp:hover {
    color: #FFFFFF;
    background: #397D55;
    border-color: #397D55;
}

/* =====================================
   RESPONSIVE
===================================== */

@media (max-width: 1100px) {
    .show-layout {
        grid-template-columns: minmax(0, 1fr) 245px;
        gap: 14px;
    }

    .detail-section {
        padding: 18px;
    }
}

@media (max-width: 850px) {
    .show-layout {
        grid-template-columns: 1fr;
    }

    .show-sidebar {
        position: static;
        display: grid;
        grid-template-columns: 1fr 1fr;
    }
}

@media (max-width: 600px) {
    .show-heading {
        align-items: flex-start;
        flex-direction: column;
    }

    .detail-grid {
        grid-template-columns: 1fr;
    }

    .detail-item.full-width {
        grid-column: auto;
    }

    .show-sidebar {
        grid-template-columns: 1fr;
    }

    .show-footer {
        justify-content: stretch;
    }

    .show-footer a {
        flex: 1;
    }
}

</style>
@endpush
