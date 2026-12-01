@extends('layouts.admin')

@section('title', 'Dashboard | Bliss Bali')

@section('content')
<div class="dashboard-page">

    <!-- Sambutan Admin -->
    <section class="dashboard-welcome">
        <div class="welcome-accent"></div>

        <img
            src="{{ asset('images/bali-landscape.png') }}"
            alt="Ilustrasi lanskap Bali"
            class="welcome-landscape"
            aria-hidden="true"
        >

        <div class="welcome-content">
            <span class="welcome-label">BLISS BALI CATERING & EVENT</span>
            <h1>Selamat Datang, {{ auth()->user()->name }}</h1>
            <p>Pantau dan kelola aktivitas Bliss Bali dalam satu tempat.</p>
        </div>
    </section>

    <!-- Statistik Dashboard -->
    <section class="dashboard-statistics">
        <div class="stat-card">
            <div class="stat-icon">▦</div>
            <div class="stat-information">
                <span>Total Kategori</span>
                <h2>{{ $jumlahKategori }}</h2>
                <small>Kategori produk tersimpan</small>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">⬡</div>
            <div class="stat-information">
                <span>Paket Catering</span>
                <h2>{{ $jumlahPaket }}</h2>
                <small>Paket catering tersedia</small>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">♧</div>
            <div class="stat-information">
                <span>Isi Menu</span>
                <h2>{{ $jumlahMenu }}</h2>
                <small>Item menu tersimpan</small>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">◷</div>
            <div class="stat-information">
                <span>Kunjungan Website</span>
                <h2>{{ $jumlahKunjungan }}</h2>
                <small>{{ $kunjunganHariIni }} kunjungan hari ini</small>
            </div>
        </div>
    </section>

    <!-- Konten Dashboard -->
    <section class="dashboard-main-grid">
        <!-- Jadwal Acara -->
        <div class="dashboard-panel schedule-panel">
            <img
                src="{{ asset('images/floral-ornament.png') }}"
                alt=""
                class="panel-floral"
                aria-hidden="true"
            >

            <div class="panel-heading">
                <div>
                    <span class="panel-label">AGENDA KEGIATAN</span>
                    <h3>Jadwal Acara Mendatang</h3>
                    <p>Daftar kegiatan Bliss Bali yang telah dijadwalkan.</p>
                </div>

                <button
                    type="button"
                    class="btn-add-schedule"
                    id="btnBukaModalJadwal">
                    + Tambah
                </button>
            </div>

            <div class="schedule-list">
                @forelse ($jadwalMendatang as $jadwal)
                    <div class="schedule-item">
                        <div class="schedule-date">
                            <strong>{{ $jadwal->tanggal_acara->format('d') }}</strong>
                            <span>{{ $jadwal->tanggal_acara->translatedFormat('M Y') }}</span>
                        </div>

                        <div class="schedule-information">
                            <strong>{{ $jadwal->nama_acara }}</strong>
                            <span>{{ $jadwal->lokasi ?? 'Lokasi belum ditentukan' }}</span>
                            @if ($jadwal->waktu_acara)
                                <small>Pukul {{ $jadwal->waktu_acara }}</small>
                            @endif
                        </div>

                        <div class="schedule-item-actions">
                            <span class="schedule-status">{{ ucfirst($jadwal->status) }}</span>
                            <button
                                type="button"
                                class="btn-schedule-edit"
                                data-id="{{ $jadwal->id }}"
                                data-url="{{ route('admin.jadwal.update', $jadwal->id) }}"
                                data-nama="{{ $jadwal->nama_acara }}"
                                data-tanggal="{{ $jadwal->tanggal_acara->format('Y-m-d') }}"
                                data-waktu="{{ $jadwal->waktu_acara ? substr((string) $jadwal->waktu_acara, 0, 5) : '' }}"
                                data-lokasi="{{ $jadwal->lokasi }}"
                                data-keterangan="{{ $jadwal->keterangan }}">
                                Edit
                            </button>
                            <form action="{{ route('admin.jadwal.selesai', $jadwal->id) }}" method="POST" class="form-complete-schedule">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn-schedule-complete">Tandai Selesai</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="empty-schedule">
                        <div class="empty-icon">▦</div>
                        <h4>Belum Ada Jadwal Acara</h4>
                        <p>Jadwal kegiatan yang ditambahkan nantinya akan ditampilkan di bagian ini.</p>
                    </div>
                @endforelse
            </div>

            <!-- Riwayat Acara Selesai -->
            <div class="schedule-history">
                <div class="history-heading">
                    <div>
                        <span class="panel-label">ARSIP KEGIATAN</span>
                        <h4>Riwayat Acara Selesai</h4>
                        <p>Daftar kegiatan Bliss Bali yang telah dilaksanakan.</p>
                    </div>
                    <span class="history-icon" aria-hidden="true">&#10003;</span>
                </div>

                <div class="history-list">
                    @forelse ($jadwalSelesai as $jadwal)
                        <div class="history-item">
                            <div class="schedule-date history-date">
                                <strong>{{ $jadwal->tanggal_acara->format('d') }}</strong>
                                <span>{{ $jadwal->tanggal_acara->translatedFormat('M Y') }}</span>
                            </div>

                            <div class="schedule-information">
                                <strong>{{ $jadwal->nama_acara }}</strong>
                                <span>{{ $jadwal->lokasi ?? 'Lokasi belum ditentukan' }}</span>
                                @if ($jadwal->waktu_acara)
                                    <small>Pukul {{ $jadwal->waktu_acara }}</small>
                                @endif
                            </div>

                            <span class="history-status">Selesai</span>
                        </div>
                    @empty
                        <div class="empty-history">
                            Belum ada riwayat acara selesai.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Informasi Pengelolaan -->
        <div class="dashboard-side-content">
            <div class="dashboard-panel information-panel">
                <span class="panel-label">PENGELOLAAN</span>
                <h3>Informasi Produk</h3>
                <p>Kelola kategori, paket catering, dan isi menu agar katalog pelanggan selalu diperbarui.</p>

                <div class="information-divider"></div>

                <div class="information-row">
                    <span>Kategori Produk</span>
                    <strong>{{ $jumlahKategori }}</strong>
                </div>
                <div class="information-row">
                    <span>Paket Catering</span>
                    <strong>{{ $jumlahPaket }}</strong>
                </div>
                <div class="information-row">
                    <span>Item Menu</span>
                    <strong>{{ $jumlahMenu }}</strong>
                </div>

                <a href="{{ route('admin.kategori.index') }}" class="dashboard-action">
                    Kelola Kategori <span>→</span>
                </a>
            </div>

            <div class="dashboard-panel visit-panel">
                <span class="panel-label">AKTIVITAS WEBSITE</span>
                <h3>Kunjungan Website</h3>
                <div class="visit-total">
                    <strong>{{ $jumlahKunjungan }}</strong>
                    <span>Total kunjungan tercatat</span>
                </div>
                <div class="visit-today">
                    <span>Kunjungan hari ini</span>
                    <strong>{{ $kunjunganHariIni }}</strong>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer Dashboard -->
    <div class="dashboard-footer">
        <span>Bliss Bali Catering & Event</span>
        <span>Administration Panel</span>
    </div>
</div>

<!-- Modal Tambah Jadwal: menggunakan overlay mandiri, tidak bergantung pada Bootstrap Modal -->
<div class="schedule-modal-overlay" id="modalTambahJadwal" aria-hidden="true" data-has-errors="{{ $errors->any() ? '1' : '0' }}">
    <div class="schedule-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="judulModalJadwal">
        <form action="{{ route('admin.jadwal.store') }}" method="POST" class="schedule-modal-content">
            @csrf
            <div class="schedule-modal-header">
                <h5 class="schedule-modal-title" id="judulModalJadwal">Tambah Jadwal Acara</h5>
                <button type="button" class="schedule-modal-close" id="btnTutupModalJadwal" aria-label="Tutup">&times;</button>
            </div>

            <div class="schedule-modal-body">
                <div class="mb-3">
                    <label for="nama_acara" class="form-label">Nama Acara</label>
                    <input type="text" name="nama_acara" id="nama_acara" class="form-control"
                           value="{{ old('nama_acara') }}" maxlength="150"
                           placeholder="Masukkan nama acara" required>
                    @error('nama_acara')<small class="text-danger">{{ $message }}</small>@enderror
                </div>

                <div class="mb-3">
                    <label for="tanggal_acara" class="form-label">Tanggal Acara</label>
                    <input type="date" name="tanggal_acara" id="tanggal_acara" class="form-control"
                           value="{{ old('tanggal_acara') }}" min="{{ today()->toDateString() }}" required>
                    @error('tanggal_acara')<small class="text-danger">{{ $message }}</small>@enderror
                </div>

                <div class="mb-3">
                    <label for="waktu_acara" class="form-label">Waktu Acara</label>
                    <input type="time" name="waktu_acara" id="waktu_acara" class="form-control"
                           value="{{ old('waktu_acara') }}">
                    @error('waktu_acara')<small class="text-danger">{{ $message }}</small>@enderror
                </div>

                <div class="mb-3">
                    <label for="lokasi" class="form-label">Lokasi Acara</label>
                    <input type="text" name="lokasi" id="lokasi" class="form-control"
                           value="{{ old('lokasi') }}" placeholder="Masukkan lokasi acara">
                    @error('lokasi')<small class="text-danger">{{ $message }}</small>@enderror
                </div>

                <div class="mb-3">
                    <label for="keterangan" class="form-label">Keterangan</label>
                    <textarea name="keterangan" id="keterangan" class="form-control" rows="3"
                              placeholder="Keterangan tambahan acara">{{ old('keterangan') }}</textarea>
                    @error('keterangan')<small class="text-danger">{{ $message }}</small>@enderror
                </div>

                <input type="hidden" name="status" value="terjadwal">
            </div>

            <div class="schedule-modal-footer">
                <button type="button" class="btn-modal-cancel" id="btnBatalModalJadwal">Batal</button>
                <button type="submit" class="btn-save-schedule">Simpan Jadwal</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Jadwal Acara -->
<div class="schedule-modal-overlay" id="modalEditJadwal" aria-hidden="true"
     data-has-errors="{{ ($errors->any() && old('_method') === 'PUT') ? '1' : '0' }}">
    <div class="schedule-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="judulModalEditJadwal">
        <form action="#" method="POST" class="schedule-modal-content" id="formEditJadwal">
            @csrf
            @method('PUT')
            <input type="hidden" name="jadwal_id" id="edit_jadwal_id" value="{{ old('jadwal_id') }}">
            <div class="schedule-modal-header">
                <h5 class="schedule-modal-title" id="judulModalEditJadwal">Edit Jadwal Acara</h5>
                <button type="button" class="schedule-modal-close" id="btnTutupModalEditJadwal" aria-label="Tutup">&times;</button>
            </div>
            <div class="schedule-modal-body">
                <div class="mb-3">
                    <label for="edit_nama_acara" class="form-label">Nama Acara</label>
                    <input type="text" name="nama_acara" id="edit_nama_acara" class="form-control" value="{{ old('nama_acara') }}" maxlength="150" required>
                    @error('nama_acara')<small class="text-danger">{{ $message }}</small>@enderror
                </div>
                <div class="mb-3">
                    <label for="edit_tanggal_acara" class="form-label">Tanggal Acara</label>
                    <input type="date" name="tanggal_acara" id="edit_tanggal_acara" class="form-control" value="{{ old('tanggal_acara') }}" min="{{ today()->toDateString() }}" required>
                    @error('tanggal_acara')<small class="text-danger">{{ $message }}</small>@enderror
                </div>
                <div class="mb-3">
                    <label for="edit_waktu_acara" class="form-label">Waktu Acara</label>
                    <input type="time" name="waktu_acara" id="edit_waktu_acara" class="form-control" value="{{ old('waktu_acara') }}">
                    @error('waktu_acara')<small class="text-danger">{{ $message }}</small>@enderror
                </div>
                <div class="mb-3">
                    <label for="edit_lokasi" class="form-label">Lokasi Acara</label>
                    <input type="text" name="lokasi" id="edit_lokasi" class="form-control" value="{{ old('lokasi') }}" placeholder="Masukkan lokasi acara">
                    @error('lokasi')<small class="text-danger">{{ $message }}</small>@enderror
                </div>
                <div class="mb-3">
                    <label for="edit_keterangan" class="form-label">Keterangan</label>
                    <textarea name="keterangan" id="edit_keterangan" class="form-control" rows="3">{{ old('keterangan') }}</textarea>
                    @error('keterangan')<small class="text-danger">{{ $message }}</small>@enderror
                </div>
                <input type="hidden" name="status" value="terjadwal">
            </div>
            <div class="schedule-modal-footer">
                <button type="button" class="btn-modal-cancel" id="btnBatalModalEditJadwal">Batal</button>
                <button type="submit" class="btn-save-schedule">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('styles')
<style>
    .dashboard-page {
        width: 100%;
        padding: 0 0 25px;
        color: #21180F;
    }

    /* Sambutan: tanpa margin negatif agar tidak bertabrakan dengan ornamen header */
    .dashboard-welcome {
        position: relative;
        display: flex;
        align-items: center;
        min-height: 165px;
        margin: 0 0 22px;
        padding: 10px 20px;
        overflow: hidden;
        isolation: isolate;
        z-index: 1;
    }

    /* Satu ilustrasi lanskap Bali di sisi kanan sambutan */
    .welcome-landscape {
        position: absolute;
        top: 50%;
        right: 0;
        transform: translateY(-50%);
        display: block;
        width: min(56%, 680px);
        height: 155px;
        object-fit: contain;
        object-position: right center;
        opacity: .88;
        pointer-events: none;
        z-index: 1;
    }

    /* Hilangkan gambar lanskap duplikat pada area sambutan */
.dashboard-welcome::before,
.dashboard-welcome::after {
    content: none !important;
    background-image: none !important;
}

/* Pastikan area sambutan tidak menampilkan ornamen tambahan */
.dashboard-welcome {
    background-image: none !important;
}

    .welcome-accent {
        flex: 0 0 4px;
        height: 55px;
        background: var(--gold);
        margin-right: 16px;
        border-radius: 5px;
    }

    .welcome-content {
        position: relative;
        z-index: 2;
        max-width: 52%;
    }

    .welcome-label {
        display: block;
        font-size: 9px;
        letter-spacing: 2px;
        color: var(--gold);
        margin-bottom: 5px;
        font-weight: 600;
    }

    .welcome-content h1 {
        font-family: 'Playfair Display', serif;
        font-size: clamp(25px, 3vw, 38px);
        font-weight: 700;
        margin: 0;
    }

    .welcome-content p {
        font-size: 14px;
        color: #76634D;
        margin: 4px 0 0;
    }

    /* Statistik */
    .dashboard-statistics {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 20px;
    }

    .stat-card {
        min-height: 120px;
        padding: 16px;
        display: flex;
        align-items: center;
        gap: 14px;
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #F8E9D1, #F2DDBB);
        border: 1px solid #C18A35;
        border-radius: 10px;
    }

    .stat-card::after {
        content: "";
        position: absolute;
        width: 85px;
        height: 85px;
        right: -35px;
        bottom: -42px;
        background: rgba(184, 130, 39, .12);
        border-radius: 50%;
        pointer-events: none;
    }

    .stat-icon {
        flex: 0 0 44px;
        width: 44px;
        height: 44px;
        display: flex;
        justify-content: center;
        align-items: center;
        background: #AF7928;
        color: #FFFFFF;
        border-radius: 7px;
        font-size: 22px;
    }

    .stat-information { min-width: 0; }
    .stat-information span { font-size: 13px; color: #57452E; }
    .stat-information h2 {
        font-family: 'Playfair Display', serif;
        font-size: 28px;
        font-weight: 700;
        color: #A87528;
        margin: 4px 0;
    }
    .stat-information small { font-size: 10px; color: #816E55; }

    /* Panel utama */
    .dashboard-main-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.6fr) minmax(250px, .9fr);
        gap: 18px;
        align-items: stretch;
    }

    .dashboard-panel {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #FFF9F0, #F2E1C9);
        border: 1px solid #C18A35;
        border-radius: 11px;
        padding: 21px;
    }

    /* Jadwal */
    .schedule-panel { min-height: 340px; }

    .panel-floral {
        position: absolute;
        right: 0;
        bottom: 0;
        width: min(190px, 32%);
        height: auto;
        max-height: 150px;
        object-fit: contain;
        object-position: right bottom;
        opacity: .28;
        pointer-events: none;
        z-index: 0;
    }

    .panel-heading {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        position: relative;
        z-index: 1;
    }

    .panel-label {
        display: block;
        font-size: 9px;
        letter-spacing: 1.5px;
        color: #A9782C;
        font-weight: 600;
        margin-bottom: 7px;
    }

    .panel-heading h3,
    .information-panel h3,
    .visit-panel h3 {
        font-family: 'Playfair Display', serif;
        font-size: 21px;
        font-weight: 700;
        margin: 0 0 6px;
    }

    .panel-heading p,
    .information-panel p {
        font-size: 12px;
        color: #816E55;
        margin: 0;
    }

    .panel-icon {
        width: 38px;
        height: 38px;
        flex: 0 0 38px;
        display: flex;
        justify-content: center;
        align-items: center;
        background: #EBD2A9;
        color: #A87528;
        border-radius: 6px;
        font-size: 20px;
    }

    .schedule-list {
        position: relative;
        z-index: 1;
        margin-top: 18px;
    }

    .schedule-item {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 12px 0;
        border-bottom: 1px solid rgba(184, 130, 39, .25);
    }

    .schedule-date {
        min-width: 58px;
        min-height: 58px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        background: #F4E3C8;
        border: 1px solid #C18A35;
        border-radius: 6px;
    }

    .schedule-date strong {
        font-family: 'Playfair Display', serif;
        font-size: 24px;
        color: #A87528;
    }
    .schedule-date span { font-size: 10px; }

    .schedule-information {
        display: flex;
        flex-direction: column;
        flex: 1;
        gap: 3px;
        min-width: 0;
    }
    .schedule-information strong { font-size: 13px; }
    .schedule-information span,
    .schedule-information small { font-size: 11px; color: #816E55; }

    .schedule-status {
        padding: 6px 10px;
        background: #EBD7B5;
        border: 1px solid #C18A35;
        border-radius: 4px;
        font-size: 10px;
        white-space: nowrap;
    }

    .empty-schedule {
        text-align: center;
        padding: 48px 15px;
    }
    .empty-icon { font-size: 30px; color: #B78336; margin-bottom: 8px; }
    .empty-schedule h4 {
        font-family: 'Playfair Display', serif;
        font-size: 17px;
        margin-bottom: 6px;
    }
    .empty-schedule p { font-size: 12px; color: #816E55; }

    /* Panel kanan */
    .dashboard-side-content {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }
    .information-panel { flex: 1; }
    .information-divider {
        height: 1px;
        background: rgba(184, 130, 39, .35);
        margin: 15px 0 9px;
    }
    .information-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 0;
        border-bottom: 1px solid rgba(184, 130, 39, .2);
        font-size: 12px;
    }
    .information-row strong { color: #A87528; font-size: 16px; }

    .dashboard-action {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 15px;
        padding: 10px 13px;
        background: #AF7928;
        color: #FFFFFF;
        border-radius: 5px;
        text-decoration: none;
        font-size: 12px;
        transition: .2s;
    }
    .dashboard-action:hover { background: #8F601E; color: #FFFFFF; }

    /* Kunjungan */
    .visit-panel { min-height: 140px; }
    .visit-total { display: flex; flex-direction: column; margin-top: 10px; }
    .visit-total strong {
        font-family: 'Playfair Display', serif;
        font-size: 30px;
        color: #A87528;
    }
    .visit-total span,
    .visit-today span { font-size: 11px; color: #816E55; }
    .visit-today {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 9px;
        padding-top: 8px;
        border-top: 1px solid rgba(184, 130, 39, .3);
    }
    .visit-today strong { font-size: 13px; color: #A87528; }

    /* Footer */
    .dashboard-footer {
        display: flex;
        justify-content: space-between;
        margin-top: 18px;
        padding: 10px 5px;
        border-top: 1px solid rgba(184, 130, 39, .3);
        color: #947B5A;
        font-size: 10px;
    }

    /* Responsive */
    @media (max-width: 1100px) {
        .dashboard-statistics { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .dashboard-main-grid { grid-template-columns: 1fr; }
    }

    @media (max-width: 600px) {
        .dashboard-welcome { min-height: 125px; padding: 8px 5px; }
        .welcome-landscape {
            width: 48%;
            height: 100px;
            opacity: .45;
        }
        .welcome-content { max-width: 70%; }
        .welcome-content h1 { font-size: 25px; }
        .dashboard-statistics { grid-template-columns: 1fr; }
        .stat-card { min-height: 105px; }
        .dashboard-panel { padding: 16px; }
        .schedule-item { flex-wrap: wrap; }
        .dashboard-footer { gap: 10px; flex-wrap: wrap; }
        .schedule-status { margin-left: 72px; }
    }

    /* Hilangkan lanskap duplikat dari header */
.admin-header .header-landscape {
    display: none !important;
}


    /* Tombol dan modal tambah jadwal */
    .btn-add-schedule {
        background: #AF7928;
        color: #FFFFFF;
        border: none;
        border-radius: 5px;
        padding: 9px 13px;
        font-family: 'Poppins', sans-serif;
        font-size: 11px;
        cursor: pointer;
        white-space: nowrap;
        transition: .2s;
    }

    .btn-add-schedule:hover,
    .btn-save-schedule:hover {
        background: #8F601E;
        color: #FFFFFF;
    }


    /* Modal mandiri: overlay selalu di atas seluruh dashboard */
    .schedule-modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 99999;
        padding: 24px 16px;
        background: rgba(25, 20, 14, .58);
        align-items: center;
        justify-content: center;
        overflow-y: auto;
    }

    .schedule-modal-overlay.is-visible {
        display: flex;
    }

    .schedule-modal-dialog {
        width: 100%;
        max-width: 540px;
        margin: auto;
        position: relative;
    }

    .schedule-modal-content {
        width: 100%;
        background: #FFFFFF !important;
        color: #21180F;
        border: 1px solid #C18A35;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 18px 55px rgba(0, 0, 0, .22);
        opacity: 1 !important;
        filter: none !important;
    }

    .schedule-modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px 18px;
        background: #F8E9D1;
        border-bottom: 1px solid #E4C99F;
    }

    .schedule-modal-title {
        margin: 0;
        font-family: 'Playfair Display', serif;
        color: #80602D;
        font-size: 21px;
        font-weight: 700;
    }

    .schedule-modal-close {
        border: 0;
        background: transparent;
        color: #57452E;
        font-size: 30px;
        line-height: 1;
        cursor: pointer;
    }

    .schedule-modal-body {
        padding: 20px 18px;
        background: #FFFFFF;
    }

    .schedule-modal-body .form-label {
        display: block;
        margin-bottom: 7px;
        font-size: 13px;
        color: #57452E;
        font-weight: 500;
    }

    .schedule-modal-body .form-control {
        width: 100%;
        font-family: 'Poppins', sans-serif;
        font-size: 13px;
        border-color: #DDC8A8;
    }

    .schedule-modal-body .form-control:focus {
        border-color: #AF7928;
        box-shadow: 0 0 0 3px rgba(175, 121, 40, .12);
    }

    .schedule-modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
        padding: 14px 18px 17px;
        background: #FFFFFF;
        border-top: 1px solid #E9DFD0;
    }

    .btn-modal-cancel {
        background: #6C757D;
        color: #FFFFFF;
        border: 0;
        border-radius: 5px;
        padding: 9px 16px;
        font-size: 13px;
        cursor: pointer;
    }

    .btn-save-schedule {
        background: #AF7928;
        color: #FFFFFF;
        border: none;
        border-radius: 5px;
        padding: 9px 16px;
        font-size: 13px;
        cursor: pointer;
    }

    .schedule-item-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 6px;
        margin-left: auto;
    }

    .btn-schedule-edit,
    .btn-schedule-complete {
        border: 1px solid #AF7928;
        border-radius: 4px;
        padding: 6px 9px;
        font-family: 'Poppins', sans-serif;
        font-size: 10px;
        cursor: pointer;
        white-space: nowrap;
    }

    .btn-schedule-edit {
        background: #FFF8EC;
        color: #8F601E;
    }

    .btn-schedule-complete {
        background: #587A4B;
        border-color: #587A4B;
        color: #FFFFFF;
    }

    .form-complete-schedule { margin: 0; }

    /* Riwayat acara yang sudah selesai */
    .schedule-history {
        position: relative;
        z-index: 1;
        margin-top: 24px;
        padding-top: 19px;
        border-top: 1px solid rgba(184, 130, 39, .30);
    }

    .history-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 8px;
    }

    .history-heading h4 {
        margin: 0 0 5px;
        font-family: 'Playfair Display', serif;
        font-size: 17px;
        font-weight: 700;
        color: #21180F;
    }

    .history-heading p {
        margin: 0;
        color: #816E55;
        font-size: 11px;
    }

    .history-icon {
        display: flex;
        flex: 0 0 34px;
        width: 34px;
        height: 34px;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #E2EBD9;
        color: #587A4B;
        font-size: 17px;
        font-weight: 700;
    }

    .history-item {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 11px 0;
        border-bottom: 1px solid rgba(184, 130, 39, .20);
    }

    .history-date {
        background: #E8EBD9;
        border-color: #A6B18A;
    }

    .history-date strong {
        color: #64734D;
    }

    .history-status {
        padding: 6px 10px;
        border: 1px solid #A6B99A;
        border-radius: 4px;
        background: #E2EBD9;
        color: #55734D;
        font-size: 10px;
        white-space: nowrap;
    }

    .empty-history {
        padding: 17px 10px 8px;
        color: #816E55;
        font-size: 11px;
        text-align: center;
    }

    @media (max-width: 700px) {
        .history-item {
            flex-wrap: wrap;
        }

        .history-status {
            margin-left: 72px;
        }
    }

    @media (max-width: 700px) {
        .schedule-item-actions {
            width: 100%;
            margin-left: 72px;
            justify-content: flex-start;
        }
    }

</style>
@endpush


@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modalTambah = document.getElementById('modalTambahJadwal');
    const modalEdit = document.getElementById('modalEditJadwal');
    const tombolTambah = document.getElementById('btnBukaModalJadwal');

    // Konfirmasi Tandai Selesai menggunakan SweetAlert2, konsisten dengan konfirmasi Hapus.
    document.querySelectorAll('.form-complete-schedule').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();

            if (typeof Swal === 'undefined') {
                const lanjut = window.confirm(
                    'Apakah Anda yakin ingin mengubah status acara ini menjadi selesai?\n\n' +
                    'Acara tidak lagi ditampilkan pada daftar jadwal mendatang, tetapi datanya tetap tersimpan.'
                );
                if (lanjut) form.submit();
                return;
            }

            Swal.fire({
                title: 'Tandai Acara Selesai?',
                text: 'Apakah Anda yakin ingin mengubah status acara ini menjadi selesai? Data acara tetap tersimpan di sistem.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#AF7928',
                cancelButtonColor: '#6C757D',
                confirmButtonText: 'Ya, Tandai Selesai',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                focusCancel: true
            }).then(function (result) {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });

    // Pindahkan kedua modal ke body agar tidak terpengaruh stacking context layout.
    if (modalTambah) document.body.appendChild(modalTambah);
    if (modalEdit) document.body.appendChild(modalEdit);

    function bukaModal(modal) {
        if (!modal) return;
        modal.classList.add('is-visible');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        const inputPertama = modal.querySelector('input:not([type="hidden"])');
        if (inputPertama) inputPertama.focus();
    }

    function tutupModal(modal) {
        if (!modal) return;
        modal.classList.remove('is-visible');
        modal.setAttribute('aria-hidden', 'true');
        if (!document.querySelector('.schedule-modal-overlay.is-visible')) {
            document.body.style.overflow = '';
        }
    }

    if (tombolTambah) tombolTambah.addEventListener('click', function () {
        bukaModal(modalTambah);
    });

    const tombolTutupTambah = document.getElementById('btnTutupModalJadwal');
    const tombolBatalTambah = document.getElementById('btnBatalModalJadwal');
    if (tombolTutupTambah) tombolTutupTambah.addEventListener('click', () => tutupModal(modalTambah));
    if (tombolBatalTambah) tombolBatalTambah.addEventListener('click', () => tutupModal(modalTambah));

    const formEdit = document.getElementById('formEditJadwal');
    document.querySelectorAll('.btn-schedule-edit').forEach(function (button) {
        button.addEventListener('click', function () {
            if (!formEdit || !modalEdit) return;
            formEdit.action = button.dataset.url;
            document.getElementById('edit_jadwal_id').value = button.dataset.id || '';
            document.getElementById('edit_nama_acara').value = button.dataset.nama || '';
            document.getElementById('edit_tanggal_acara').value = button.dataset.tanggal || '';
            document.getElementById('edit_waktu_acara').value = button.dataset.waktu || '';
            document.getElementById('edit_lokasi').value = button.dataset.lokasi || '';
            document.getElementById('edit_keterangan').value = button.dataset.keterangan || '';
            bukaModal(modalEdit);
        });
    });

    const tombolTutupEdit = document.getElementById('btnTutupModalEditJadwal');
    const tombolBatalEdit = document.getElementById('btnBatalModalEditJadwal');
    if (tombolTutupEdit) tombolTutupEdit.addEventListener('click', () => tutupModal(modalEdit));
    if (tombolBatalEdit) tombolBatalEdit.addEventListener('click', () => tutupModal(modalEdit));

    [modalTambah, modalEdit].forEach(function (modal) {
        if (!modal) return;
        modal.addEventListener('click', function (event) {
            if (event.target === modal) tutupModal(modal);
        });
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            tutupModal(modalTambah);
            tutupModal(modalEdit);
        }
    });

    // Pertahankan modal yang sesuai jika validasi Laravel gagal.
    if (modalTambah && modalTambah.dataset.hasErrors === '1') {
        bukaModal(modalTambah);
    }

    if (modalEdit && modalEdit.dataset.hasErrors === '1') {
        const oldId = document.getElementById('edit_jadwal_id').value;
        const editButton = document.querySelector('.btn-schedule-edit[data-id="' + oldId + '"]');
        if (editButton && formEdit) formEdit.action = editButton.dataset.url;
        bukaModal(modalEdit);
    }
});
</script>
@endpush
