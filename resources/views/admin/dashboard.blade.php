@extends('layouts.admin')

@section('title', 'Dashboard | Bliss Bali')

@section('content')

<div class="dashboard-page">

    <!-- Sambutan Admin -->
    <section class="dashboard-welcome">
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
            <div class="stat-icon">
                <i class="bi bi-grid"></i>
            </div>
            <div class="stat-information">
                <span>Total Kategori</span>
                <h2>{{ $jumlahKategori }}</h2>
                <small>Kategori produk tersimpan</small>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <i class="bi bi-box-seam"></i>
            </div>
            <div class="stat-information">
                <span>Paket Catering</span>
                <h2>{{ $jumlahPaket }}</h2>
                <small>Paket catering tersedia</small>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <i class="bi bi-egg-fried"></i>
            </div>
            <div class="stat-information">
                <span>Isi Menu</span>
                <h2>{{ $jumlahMenu }}</h2>
                <small>Item menu tersimpan</small>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <i class="bi bi-bar-chart-line"></i>
            </div>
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
                    <i class="bi bi-plus-lg"></i>
                    Tambah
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
                            <span>
                                <i class="bi bi-geo-alt"></i>
                                {{ $jadwal->lokasi ?? 'Lokasi belum ditentukan' }}
                            </span>

                            @if ($jadwal->waktu_acara)
                                <small>
                                    <i class="bi bi-clock"></i>
                                    Pukul {{ $jadwal->waktu_acara }}
                                </small>
                            @endif
                        </div>

                        <div class="schedule-item-actions">

                            <span class="schedule-status">
                                {{ ucfirst($jadwal->status) }}
                            </span>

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

                            <form
                                action="{{ route('admin.jadwal.selesai', $jadwal->id) }}"
                                method="POST"
                                class="form-complete-schedule"
                            >
                                @csrf
                                @method('PATCH')

                                <button type="submit" class="btn-schedule-complete">
                                    Tandai Selesai
                                </button>
                            </form>

                        </div>

                    </div>

                @empty

                    <div class="empty-schedule">
                        <div class="empty-icon">
                            <i class="bi bi-calendar-event"></i>
                        </div>

                        <h4>Belum Ada Jadwal Acara</h4>

                        <p>
                            Jadwal kegiatan yang ditambahkan nantinya akan ditampilkan di bagian ini.
                        </p>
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

                    <span class="history-icon">
                        <i class="bi bi-check-lg"></i>
                    </span>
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
                                <span>
                                    <i class="bi bi-geo-alt"></i>
                                    {{ $jadwal->lokasi ?? 'Lokasi belum ditentukan' }}
                                </span>

                                @if ($jadwal->waktu_acara)
                                    <small>
                                        <i class="bi bi-clock"></i>
                                        Pukul {{ $jadwal->waktu_acara }}
                                    </small>
                                @endif
                            </div>

                            <span class="history-status">Selesai</span>

                        </div>

                    @empty

                        <div class="empty-history">
                            <i class="bi bi-inbox"></i>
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

                <p>
                    Kelola kategori, paket catering, dan isi menu agar katalog pelanggan selalu diperbarui.
                </p>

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
                    Kelola Kategori
                    <i class="bi bi-arrow-right"></i>
                </a>

            </div>

            <!-- Kunjungan Website -->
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

    <!-- Footer -->
    <div class="dashboard-footer">
        <span>Bliss Bali Catering & Event</span>
        <span>Administration Panel</span>
    </div>

</div>


<!-- Modal Tambah Jadwal -->
<div
    class="schedule-modal-overlay"
    id="modalTambahJadwal"
    aria-hidden="true"
    data-has-errors="{{ $errors->any() ? '1' : '0' }}"
>
    <div class="schedule-modal-dialog" role="dialog" aria-modal="true">

        <form
            action="{{ route('admin.jadwal.store') }}"
            method="POST"
            class="schedule-modal-content"
        >
            @csrf

            <div class="schedule-modal-header">
                <div>
                    <span class="modal-eyebrow">AGENDA KEGIATAN</span>
                    <h5>Tambah Jadwal Acara</h5>
                </div>

                <button
                    type="button"
                    class="schedule-modal-close"
                    id="btnTutupModalJadwal"
                    aria-label="Tutup"
                >
                    &times;
                </button>
            </div>

            <div class="schedule-modal-body">

                <div class="modal-form-group">
                    <label for="nama_acara">Nama Acara</label>
                    <input
                        type="text"
                        name="nama_acara"
                        id="nama_acara"
                        class="form-control"
                        value="{{ old('nama_acara') }}"
                        maxlength="150"
                        placeholder="Masukkan nama acara"
                        required
                    >
                    @error('nama_acara')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="modal-form-group">
                    <label for="tanggal_acara">Tanggal Acara</label>
                    <input
                        type="date"
                        name="tanggal_acara"
                        id="tanggal_acara"
                        class="form-control"
                        value="{{ old('tanggal_acara') }}"
                        min="{{ today()->toDateString() }}"
                        required
                    >
                    @error('tanggal_acara')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="modal-form-group">
                    <label for="waktu_acara">Waktu Acara</label>
                    <input
                        type="time"
                        name="waktu_acara"
                        id="waktu_acara"
                        class="form-control"
                        value="{{ old('waktu_acara') }}"
                    >
                    @error('waktu_acara')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="modal-form-group">
                    <label for="lokasi">Lokasi Acara</label>
                    <input
                        type="text"
                        name="lokasi"
                        id="lokasi"
                        class="form-control"
                        value="{{ old('lokasi') }}"
                        placeholder="Masukkan lokasi acara"
                    >
                    @error('lokasi')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="modal-form-group">
                    <label for="keterangan">Keterangan</label>
                    <textarea
                        name="keterangan"
                        id="keterangan"
                        class="form-control"
                        rows="3"
                        placeholder="Keterangan tambahan acara"
                    >{{ old('keterangan') }}</textarea>
                    @error('keterangan')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <input type="hidden" name="status" value="terjadwal">

            </div>

            <div class="schedule-modal-footer">
                <button type="button" class="btn-modal-cancel" id="btnBatalModalJadwal">
                    Batal
                </button>

                <button type="submit" class="btn-save-schedule">
                    Simpan Jadwal
                </button>
            </div>

        </form>

    </div>
</div>


<!-- Modal Edit Jadwal -->
<div
    class="schedule-modal-overlay"
    id="modalEditJadwal"
    aria-hidden="true"
    data-has-errors="{{ ($errors->any() && old('_method') === 'PUT') ? '1' : '0' }}"
>
    <div class="schedule-modal-dialog" role="dialog" aria-modal="true">

        <form action="#" method="POST" class="schedule-modal-content" id="formEditJadwal">
            @csrf
            @method('PUT')

            <input
                type="hidden"
                name="jadwal_id"
                id="edit_jadwal_id"
                value="{{ old('jadwal_id') }}"
            >

            <div class="schedule-modal-header">
                <div>
                    <span class="modal-eyebrow">AGENDA KEGIATAN</span>
                    <h5>Edit Jadwal Acara</h5>
                </div>

                <button
                    type="button"
                    class="schedule-modal-close"
                    id="btnTutupModalEditJadwal"
                    aria-label="Tutup"
                >
                    &times;
                </button>
            </div>

            <div class="schedule-modal-body">

                <div class="modal-form-group">
                    <label for="edit_nama_acara">Nama Acara</label>
                    <input
                        type="text"
                        name="nama_acara"
                        id="edit_nama_acara"
                        class="form-control"
                        value="{{ old('nama_acara') }}"
                        maxlength="150"
                        required
                    >
                    @error('nama_acara')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="modal-form-group">
                    <label for="edit_tanggal_acara">Tanggal Acara</label>
                    <input
                        type="date"
                        name="tanggal_acara"
                        id="edit_tanggal_acara"
                        class="form-control"
                        value="{{ old('tanggal_acara') }}"
                        min="{{ today()->toDateString() }}"
                        required
                    >
                    @error('tanggal_acara')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="modal-form-group">
                    <label for="edit_waktu_acara">Waktu Acara</label>
                    <input
                        type="time"
                        name="waktu_acara"
                        id="edit_waktu_acara"
                        class="form-control"
                        value="{{ old('waktu_acara') }}"
                    >
                    @error('waktu_acara')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="modal-form-group">
                    <label for="edit_lokasi">Lokasi Acara</label>
                    <input
                        type="text"
                        name="lokasi"
                        id="edit_lokasi"
                        class="form-control"
                        value="{{ old('lokasi') }}"
                        placeholder="Masukkan lokasi acara"
                    >
                    @error('lokasi')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="modal-form-group">
                    <label for="edit_keterangan">Keterangan</label>
                    <textarea
                        name="keterangan"
                        id="edit_keterangan"
                        class="form-control"
                        rows="3"
                    >{{ old('keterangan') }}</textarea>
                    @error('keterangan')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <input type="hidden" name="status" value="terjadwal">

            </div>

            <div class="schedule-modal-footer">
                <button type="button" class="btn-modal-cancel" id="btnBatalModalEditJadwal">
                    Batal
                </button>

                <button type="submit" class="btn-save-schedule">
                    Simpan Perubahan
                </button>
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
        color: #59452B;
        font-family: 'Poppins', sans-serif;
    }

    .dashboard-page * {
        font-family: 'Poppins', sans-serif;
    }

    /* Sambutan */
    .dashboard-welcome {
        position: relative;
        display: flex;
        align-items: center;
        min-height: 155px;
        margin-bottom: 22px;
        padding: 25px 30px;
        overflow: hidden;
        isolation: isolate;
        background: #FFFDFA;
        border: 1px solid #E9D9C4;
        border-radius: 13px;
        box-shadow: 0 3px 12px rgba(100, 72, 39, 0.04);
    }

    .welcome-landscape {
        position: absolute;
        top: 50%;
        right: 15px;
        transform: translateY(-50%);
        width: min(48%, 580px);
        height: 140px;
        object-fit: contain;
        object-position: right center;
        opacity: .72;
        pointer-events: none;
        z-index: 1;
    }

    .welcome-content {
        position: relative;
        z-index: 2;
        max-width: 60%;
    }

    .welcome-label {
        display: block;
        font-size: 10px;
        letter-spacing: 1.7px;
        color: #AD8039;
        margin-bottom: 8px;
        font-weight: 600;
    }

    .welcome-content h1 {
        color: #59452B;
        font-size: clamp(22px, 2.5vw, 31px);
        font-weight: 700;
        margin: 0;
    }

    .welcome-content p {
        font-size: 12px;
        color: #927D65;
        margin: 7px 0 0;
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
        padding: 17px;
        display: flex;
        align-items: center;
        gap: 14px;
        background: #FFFDFA;
        border: 1px solid #E9D9C4;
        border-radius: 11px;
        box-shadow: 0 3px 12px rgba(100, 72, 39, 0.035);
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 16px rgba(100, 72, 39, 0.08);
    }

    .stat-icon {
        flex: 0 0 46px;
        width: 46px;
        height: 46px;
        display: flex;
        justify-content: center;
        align-items: center;
        background: #D6AD87;
        color: #59452B;
        border-radius: 9px;
        font-size: 20px;
    }

    .stat-information {
        min-width: 0;
    }

    .stat-information span {
        display: block;
        font-size: 11px;
        color: #806B52;
    }

    .stat-information h2 {
        font-size: 27px;
        font-weight: 700;
        color: #59452B;
        margin: 3px 0;
    }

    .stat-information small {
        font-size: 10px;
        color: #A18D75;
    }

    /* Layout utama */
    .dashboard-main-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.6fr) minmax(260px, .9fr);
        gap: 18px;
        align-items: stretch;
    }

    .dashboard-panel {
        position: relative;
        overflow: hidden;
        background: #FFFDFA;
        border: 1px solid #E9D9C4;
        border-radius: 12px;
        padding: 22px;
        box-shadow: 0 3px 12px rgba(100, 72, 39, 0.04);
    }

    /* Panel jadwal */
    .schedule-panel {
        min-height: 340px;
    }

    .panel-heading {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 15px;
    }

    .panel-label {
        display: block;
        font-size: 10px;
        letter-spacing: 1.4px;
        color: #AD8039;
        font-weight: 600;
        margin-bottom: 7px;
    }

    .panel-heading h3,
    .information-panel h3,
    .visit-panel h3 {
        color: #59452B;
        font-size: 17px;
        font-weight: 600;
        margin: 0 0 6px;
    }

    .panel-heading p,
    .information-panel p {
        font-size: 11px;
        line-height: 1.6;
        color: #927D65;
        margin: 0;
    }

    .btn-add-schedule {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        background: #D6AD87;
        color: #59452B;
        border: 1px solid #C49A60;
        border-radius: 7px;
        padding: 9px 13px;
        font-size: 11px;
        font-weight: 600;
        cursor: pointer;
        white-space: nowrap;
        transition: .2s;
    }

    .btn-add-schedule:hover,
    .btn-save-schedule:hover {
        background: #C99B6F;
        color: #fff;
    }

    .schedule-list {
        margin-top: 18px;
    }

    .schedule-item {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 13px 0;
        border-bottom: 1px solid #F0E7DC;
    }

    .schedule-date {
        min-width: 58px;
        min-height: 58px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        background: #F5E8D6;
        border: 1px solid #E5D2B8;
        border-radius: 8px;
    }

    .schedule-date strong {
        font-size: 22px;
        font-weight: 700;
        color: #89652F;
    }

    .schedule-date span {
        font-size: 9px;
        color: #806B52;
    }

    .schedule-information {
        display: flex;
        flex-direction: column;
        flex: 1;
        gap: 4px;
        min-width: 0;
    }

    .schedule-information strong {
        font-size: 12px;
        font-weight: 600;
        color: #59452B;
    }

    .schedule-information span,
    .schedule-information small {
        font-size: 10px;
        color: #927D65;
        overflow-wrap: anywhere;
    }

    .schedule-information i {
        margin-right: 3px;
    }

    .schedule-status {
        padding: 5px 10px;
        background: #F5EBD9;
        border: 1px solid #E8D6B8;
        border-radius: 20px;
        color: #89652F;
        font-size: 9px;
        white-space: nowrap;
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
        border-radius: 6px;
        padding: 6px 9px;
        font-size: 9px;
        font-weight: 500;
        cursor: pointer;
        white-space: nowrap;
        transition: .2s;
    }

    .btn-schedule-edit {
        border: 1px solid #D8C5AC;
        background: #FAF3E9;
        color: #806B52;
    }

    .btn-schedule-edit:hover {
        background: #F0E0C8;
    }

    .btn-schedule-complete {
        border: 1px solid #AFC3A8;
        background: #E5F0E5;
        color: #557B55;
    }

    .btn-schedule-complete:hover {
        background: #D5E6D2;
    }

    .form-complete-schedule {
        margin: 0;
    }

    /* Empty state jadwal */
    .empty-schedule {
        text-align: center;
        padding: 48px 15px;
    }

    .empty-icon {
        font-size: 28px;
        color: #AD8039;
        margin-bottom: 10px;
    }

    .empty-schedule h4 {
        font-size: 13px;
        font-weight: 600;
        color: #59452B;
        margin-bottom: 7px;
    }

    .empty-schedule p {
        font-size: 11px;
        line-height: 1.6;
        color: #927D65;
        margin: 0;
    }

    /* Riwayat acara */
    .schedule-history {
        margin-top: 25px;
        padding-top: 20px;
        border-top: 1px solid #EFE4D5;
    }

    .history-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 10px;
    }

    .history-heading h4 {
        margin: 0 0 5px;
        font-size: 14px;
        font-weight: 600;
        color: #59452B;
    }

    .history-heading p {
        margin: 0;
        color: #927D65;
        font-size: 10px;
    }

    .history-icon {
        display: flex;
        flex: 0 0 35px;
        width: 35px;
        height: 35px;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #E5F0E5;
        color: #557B55;
        font-size: 17px;
    }

    .history-item {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 11px 0;
        border-bottom: 1px solid #F0E7DC;
    }

    .history-date {
        background: #EDF1E8;
        border-color: #D3DDC9;
    }

    .history-date strong {
        color: #557B55;
    }

    .history-status {
        padding: 5px 10px;
        border: 1px solid #C7D9C3;
        border-radius: 20px;
        background: #E5F0E5;
        color: #557B55;
        font-size: 9px;
        white-space: nowrap;
    }

    .empty-history {
        padding: 18px 10px;
        color: #9A8872;
        font-size: 11px;
        text-align: center;
    }

    .empty-history i {
        display: block;
        margin-bottom: 7px;
        font-size: 20px;
    }

    /* Panel kanan */
    .dashboard-side-content {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .information-panel {
        flex: 1;
    }

    .information-divider {
        height: 1px;
        background: #EFE4D5;
        margin: 17px 0 9px;
    }

    .information-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 0;
        border-bottom: 1px solid #F0E7DC;
        font-size: 11px;
        color: #806B52;
    }

    .information-row strong {
        color: #59452B;
        font-size: 14px;
        font-weight: 600;
    }

    .dashboard-action {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-top: 17px;
        padding: 11px 13px;
        background: #D6AD87;
        border: 1px solid #C49A60;
        color: #59452B;
        border-radius: 7px;
        text-decoration: none;
        font-size: 11px;
        font-weight: 600;
        transition: .2s;
    }

    .dashboard-action:hover {
        background: #C99B6F;
        color: #fff;
    }

    /* Panel kunjungan */
    .visit-panel {
        min-height: 150px;
    }

    .visit-total {
        display: flex;
        flex-direction: column;
        margin-top: 12px;
    }

    .visit-total strong {
        font-size: 29px;
        font-weight: 700;
        color: #59452B;
    }

    .visit-total span,
    .visit-today span {
        font-size: 10px;
        color: #927D65;
    }

    .visit-today {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 12px;
        padding-top: 10px;
        border-top: 1px solid #EFE4D5;
    }

    .visit-today strong {
        font-size: 13px;
        color: #89652F;
    }

    /* Footer */
    .dashboard-footer {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        margin-top: 20px;
        padding: 13px 5px;
        border-top: 1px solid #E9D9C4;
        color: #A18D75;
        font-size: 10px;
    }

    /* Modal */
    .schedule-modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 99999;
        padding: 24px 16px;
        background: rgba(45, 34, 22, .48);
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
        background: #FFFDFA;
        color: #59452B;
        border: 1px solid #E5D2B8;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 18px 55px rgba(0, 0, 0, .18);
    }

    .schedule-modal-content * {
        font-family: 'Poppins', sans-serif;
    }

    .schedule-modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 17px 20px;
        background: #F5E8D6;
        border-bottom: 1px solid #E9D9C4;
    }

    .modal-eyebrow {
        display: block;
        color: #AD8039;
        font-size: 9px;
        font-weight: 600;
        letter-spacing: 1.3px;
        margin-bottom: 5px;
    }

    .schedule-modal-title,
    .schedule-modal-header h5 {
        margin: 0;
        color: #59452B;
        font-size: 17px;
        font-weight: 600;
    }

    .schedule-modal-close {
        border: 0;
        background: transparent;
        color: #806B52;
        font-size: 28px;
        line-height: 1;
        cursor: pointer;
    }

    .schedule-modal-body {
        max-height: 65vh;
        overflow-y: auto;
        padding: 20px;
        background: #FFFDFA;
    }

    .modal-form-group {
        margin-bottom: 17px;
    }

    .modal-form-group:last-child {
        margin-bottom: 0;
    }

    .schedule-modal-body .form-label,
    .modal-form-group label {
        display: block;
        margin-bottom: 7px;
        font-size: 11px;
        color: #685239;
        font-weight: 600;
    }

    .schedule-modal-body .form-control {
        width: 100%;
        min-height: 42px;
        padding: 9px 12px;
        border: 1px solid #E3D3BF;
        border-radius: 7px;
        background: #FFFEFC;
        color: #59452B;
        font-size: 11px;
        box-shadow: none;
    }

    .schedule-modal-body textarea.form-control {
        min-height: 90px;
        resize: vertical;
    }

    .schedule-modal-body .form-control:focus {
        border-color: #C49A60;
        box-shadow: 0 0 0 3px rgba(196, 154, 96, .12);
    }

    .schedule-modal-body .text-danger {
        display: block;
        margin-top: 5px;
        font-size: 10px;
    }

    .schedule-modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
        padding: 14px 20px 17px;
        background: #FFFDFA;
        border-top: 1px solid #EFE4D5;
    }

    .btn-modal-cancel,
    .btn-save-schedule {
        border-radius: 7px;
        padding: 9px 16px;
        font-size: 11px;
        font-weight: 600;
        cursor: pointer;
        transition: .2s;
    }

    .btn-modal-cancel {
        background: #fffdf9;
        color: #806B52;
        border: 1px solid #D8C5AC;
    }

    .btn-modal-cancel:hover {
        background: #F5E8D6;
    }

    .btn-save-schedule {
        background: #D6AD87;
        color: #59452B;
        border: 1px solid #C49A60;
    }

    /* Responsive */
    @media (max-width: 1100px) {
        .dashboard-statistics {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .dashboard-main-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 700px) {
        .dashboard-welcome {
            min-height: 130px;
            padding: 20px;
        }

        .welcome-landscape {
            width: 45%;
            height: 100px;
            opacity: .35;
        }

        .welcome-content {
            max-width: 75%;
        }

        .welcome-content h1 {
            font-size: 22px;
        }

        .dashboard-statistics {
            grid-template-columns: 1fr;
        }

        .dashboard-panel {
            padding: 17px;
        }

        .schedule-item,
        .history-item {
            flex-wrap: wrap;
        }

        .schedule-item-actions {
            width: 100%;
            margin-left: 71px;
            justify-content: flex-start;
        }

        .history-status {
            margin-left: 71px;
        }

        .dashboard-footer {
            flex-wrap: wrap;
        }
    }

    @media (max-width: 420px) {
        .welcome-content {
            max-width: 100%;
        }

        .welcome-landscape {
            opacity: .18;
        }

        .panel-heading {
            flex-wrap: wrap;
        }

        .btn-add-schedule {
            width: 100%;
        }

        .schedule-modal-footer {
            flex-wrap: wrap;
        }

        .btn-modal-cancel,
        .btn-save-schedule {
            flex: 1;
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

    // Konfirmasi Tandai Selesai
    document.querySelectorAll('.form-complete-schedule').forEach(function (form) {

        form.addEventListener('submit', function (event) {

            event.preventDefault();

            if (typeof Swal === 'undefined') {
                const lanjut = window.confirm(
                    'Apakah Anda yakin ingin mengubah status acara ini menjadi selesai?\n\n' +
                    'Data acara tetap tersimpan di sistem.'
                );

                if (lanjut) form.submit();
                return;
            }

            Swal.fire({
                title: 'Tandai Acara Selesai?',
                text: 'Apakah Anda yakin ingin mengubah status acara ini menjadi selesai? Data acara tetap tersimpan di sistem.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#AD8039',
                cancelButtonColor: '#777777',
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

    // Pindahkan modal ke body agar berada di atas seluruh layout.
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

    // Modal Tambah
    if (tombolTambah) {
        tombolTambah.addEventListener('click', function () {
            bukaModal(modalTambah);
        });
    }

    const tombolTutupTambah = document.getElementById('btnTutupModalJadwal');
    const tombolBatalTambah = document.getElementById('btnBatalModalJadwal');

    if (tombolTutupTambah) {
        tombolTutupTambah.addEventListener('click', function () {
            tutupModal(modalTambah);
        });
    }

    if (tombolBatalTambah) {
        tombolBatalTambah.addEventListener('click', function () {
            tutupModal(modalTambah);
        });
    }

    // Modal Edit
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

    if (tombolTutupEdit) {
        tombolTutupEdit.addEventListener('click', function () {
            tutupModal(modalEdit);
        });
    }

    if (tombolBatalEdit) {
        tombolBatalEdit.addEventListener('click', function () {
            tutupModal(modalEdit);
        });
    }

    // Tutup modal saat klik area luar.
    [modalTambah, modalEdit].forEach(function (modal) {

        if (!modal) return;

        modal.addEventListener('click', function (event) {
            if (event.target === modal) {
                tutupModal(modal);
            }
        });

    });

    // Tutup modal dengan tombol Escape.
    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {
            tutupModal(modalTambah);
            tutupModal(modalEdit);
        }

    });

    // Buka kembali modal jika validasi Laravel gagal.
    if (modalTambah && modalTambah.dataset.hasErrors === '1') {
        bukaModal(modalTambah);
    }

    if (modalEdit && modalEdit.dataset.hasErrors === '1') {

        const oldId = document.getElementById('edit_jadwal_id').value;

        const editButton = document.querySelector(
            '.btn-schedule-edit[data-id="' + oldId + '"]'
        );

        if (editButton && formEdit) {
            formEdit.action = editButton.dataset.url;
        }

        bukaModal(modalEdit);
    }

});
</script>
@endpush
