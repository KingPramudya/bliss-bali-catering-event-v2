
@extends('layouts.admin')

@section('title', 'Dokumentasi Kegiatan | Bliss Bali')

@section('content')

<div class="dokumentasi-page">

    <div class="page-heading">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <span class="page-eyebrow">PENGELOLAAN KONTEN</span>
                <h1 class="page-title mt-2">Dokumentasi Kegiatan</h1>
                <p class="mb-0">Kelola dokumentasi kegiatan Bliss Bali.</p>
            </div>

            <a href="{{ route('admin.dokumentasi.create') }}" class="btn btn-tambah">
                <span>+</span> Tambah Dokumentasi
            </a>
        </div>
    </div>

    <div class="page-panel">

        @if(session('success'))
            <div class="alert alert-success custom-alert">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger custom-alert">
                {{ session('error') }}
            </div>
        @endif

        <div class="section-header">
            <div>
                <h4>Daftar Dokumentasi</h4>
                <p>Total <strong>{{ $dokumentasi->total() }}</strong> dokumentasi tersimpan</p>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table dokumentasi-table align-middle">
                <thead>
                    <tr>
                        <th width="65">No.</th>
                        <th width="140">Foto</th>
                        <th width="190">Judul Kegiatan</th>
                        <th>Deskripsi</th>
                        <th width="155">Tanggal Kegiatan</th>
                        <th width="115">Status</th>
                        <th width="155" class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($dokumentasi as $index => $item)
                        <tr>
                            <td class="text-muted">
                                {{ $dokumentasi->firstItem() + $index }}
                            </td>

                            <td>
                                @if($item->foto)
                                    <img
                                        src="{{ asset('storage/' . $item->foto) }}"
                                        alt="{{ $item->judul }}"
                                        class="dokumentasi-thumbnail"
                                    >
                                @else
                                    <div class="no-photo">
                                        <span>Tidak ada foto</span>
                                    </div>
                                @endif
                            </td>

                            <td>
                                <span class="judul-kegiatan">
                                    {{ $item->judul }}
                                </span>
                            </td>

                            <td>
                                <div class="deskripsi-kegiatan" title="{{ $item->deskripsi }}">
                                    {{ $item->deskripsi ?: '-' }}
                                </div>
                            </td>

                            <td>
                                <span class="tanggal-kegiatan">
                                    {{ $item->tanggal_kegiatan
                                        ? $item->tanggal_kegiatan->format('d/m/Y')
                                        : '-' }}
                                </span>
                            </td>

                            <td>
                                @if($item->status)
                                    <span class="status-badge status-aktif">Aktif</span>
                                @else
                                    <span class="status-badge status-nonaktif">Nonaktif</span>
                                @endif
                            </td>

                            <td>
                                <div class="action-buttons">
                                    <a
                                        href="{{ route('admin.dokumentasi.edit', $item->id) }}"
                                        class="btn-action btn-edit"
                                        title="Edit dokumentasi"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.dokumentasi.destroy', $item->id) }}"
                                        method="POST"
                                        class="form-hapus-dokumentasi"
                                        data-nama="{{ $item->judul }}"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn-action btn-hapus"
                                            title="Hapus dokumentasi"
                                        >
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <div class="empty-icon">▧</div>
                                    <h5>Belum Ada Dokumentasi Kegiatan</h5>
                                    <p>
                                        Silakan tambahkan dokumentasi kegiatan terlebih dahulu.
                                    </p>

                                    <a
                                        href="{{ route('admin.dokumentasi.create') }}"
                                        class="btn btn-tambah"
                                    >
                                        <span>+</span> Tambah Dokumentasi
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($dokumentasi->hasPages())
            <div class="pagination-wrapper">
                {{ $dokumentasi->links() }}
            </div>
        @endif

    </div>

</div>

@endsection

@push('styles')
<style>
    .dokumentasi-page {
        font-family: 'Poppins', sans-serif;
        color: #59452B;
    }

    .dokumentasi-page .page-heading {
        background: #FDF5E8;
    }

    .dokumentasi-page .page-title,
    .dokumentasi-page h1,
    .dokumentasi-page h2,
    .dokumentasi-page h3,
    .dokumentasi-page h4,
    .dokumentasi-page h5,
    .dokumentasi-page p,
    .dokumentasi-page span,
    .dokumentasi-page a,
    .dokumentasi-page button,
    .dokumentasi-page table {
        font-family: 'Poppins', sans-serif;
    }

    .dokumentasi-page .page-eyebrow {
        color: #AD8039;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 1.5px;
    }

    .dokumentasi-page .page-heading p {
        color: #927D65;
        font-size: 13px;
        margin-top: 5px;
    }

    .dokumentasi-page .btn-tambah {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 18px;
        border: 1px solid #C49A60;
        border-radius: 8px;
        background: #D6AD87;
        color: #59452B;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .dokumentasi-page .btn-tambah:hover {
        background: #C99B6F;
        border-color: #B88A5F;
        color: #fff;
        transform: translateY(-1px);
    }

    .dokumentasi-page .btn-tambah span {
        font-size: 18px;
        line-height: 1;
    }

    .dokumentasi-page .page-panel {
        padding: 25px;
        background: #fffdf9;
        border: 1px solid #E9D9C4;
        border-radius: 13px;
        box-shadow: 0 3px 12px rgba(100, 72, 39, 0.04);
    }

    .dokumentasi-page .custom-alert {
        border: none;
        border-radius: 8px;
        font-size: 12px;
        margin-bottom: 20px;
    }

    .dokumentasi-page .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 22px;
    }

    .dokumentasi-page .section-header h4 {
        color: #59452B;
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .dokumentasi-page .section-header p {
        color: #9A8872;
        font-size: 11px;
        margin-bottom: 0;
    }

    .dokumentasi-page .section-header strong {
        color: #AD8039;
        font-weight: 600;
    }

    .dokumentasi-page .table-responsive {
        border: 1px solid #EADCC9;
        border-radius: 9px;
    }

    .dokumentasi-page .dokumentasi-table {
        width: 100%;
        min-width: 950px;
        margin-bottom: 0;
        border-collapse: separate;
        border-spacing: 0;
    }

    .dokumentasi-page .dokumentasi-table thead th {
        padding: 15px 13px;
        background: #F5E8D6;
        color: #735B3D;
        border-bottom: 1px solid #E5D2B8;
        border-top: none;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .dokumentasi-page .dokumentasi-table tbody td {
        padding: 14px 13px;
        color: #6F5A42;
        border-bottom: 1px solid #F0E7DC;
        font-size: 11px;
        vertical-align: middle;
    }

    .dokumentasi-page .dokumentasi-table tbody tr:last-child td {
        border-bottom: none;
    }

    .dokumentasi-page .dokumentasi-table tbody tr:hover {
        background: #FFFAF3;
    }

    .dokumentasi-page .judul-kegiatan {
        color: #59452B;
        font-size: 11px;
        font-weight: 600;
    }

    .dokumentasi-page .deskripsi-kegiatan {
        max-width: 250px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        color: #927D65;
        font-size: 11px;
    }

    .dokumentasi-page .tanggal-kegiatan {
        color: #806B52;
        white-space: nowrap;
        font-size: 11px;
    }

    .dokumentasi-page .dokumentasi-thumbnail {
        display: block;
        width: 100px;
        height: 75px;
        object-fit: cover;
        border-radius: 7px;
        border: 1px solid #E9D9C4;
    }

    .dokumentasi-page .no-photo {
        display: flex;
        width: 100px;
        height: 75px;
        align-items: center;
        justify-content: center;
        padding: 5px;
        border: 1px dashed #D8C5AC;
        border-radius: 7px;
        background: #FAF3E9;
        color: #A18D75;
        font-size: 9px;
        text-align: center;
    }

    .dokumentasi-page .status-badge {
        display: inline-block;
        padding: 5px 11px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 500;
        white-space: nowrap;
    }

    .dokumentasi-page .status-aktif {
        background: #E5F0E5;
        color: #557B55;
    }

    .dokumentasi-page .status-nonaktif {
        background: #F0ECE7;
        color: #82786D;
    }

    .dokumentasi-page .action-buttons {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
    }

    .dokumentasi-page .action-buttons form {
        margin: 0;
    }

    .dokumentasi-page .btn-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 52px;
        padding: 6px 11px;
        border: none;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 500;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .dokumentasi-page .btn-edit {
        background: #F5E5C9;
        color: #89652F;
    }

    .dokumentasi-page .btn-edit:hover {
        background: #EBD4AB;
        color: #6D4D20;
    }

    .dokumentasi-page .btn-hapus {
        background: #F7E4DF;
        color: #A45F50;
    }

    .dokumentasi-page .btn-hapus:hover {
        background: #EED0C8;
        color: #874538;
    }

    .dokumentasi-page .empty-state {
        padding: 55px 20px;
        text-align: center;
    }

    .dokumentasi-page .empty-icon {
        display: flex;
        width: 55px;
        height: 55px;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        border-radius: 50%;
        background: #F5E8D6;
        color: #AD8039;
        font-size: 25px;
    }

    .dokumentasi-page .empty-state h5 {
        color: #59452B;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 7px;
    }

    .dokumentasi-page .empty-state p {
        color: #9A8872;
        font-size: 11px;
        margin-bottom: 18px;
    }

    .dokumentasi-page .pagination-wrapper {
        display: flex;
        justify-content: flex-end;
        margin-top: 22px;
    }

    .dokumentasi-page .pagination {
        margin-bottom: 0;
        gap: 4px;
    }

    .dokumentasi-page .page-link {
        border: 1px solid #E9D9C4;
        border-radius: 6px !important;
        color: #806B52;
        font-size: 11px;
    }

    .dokumentasi-page .page-item.active .page-link {
        background: #D6AD87;
        border-color: #D6AD87;
        color: #59452B;
    }

    .dokumentasi-page .page-item.disabled .page-link {
        color: #B9AA98;
        background: #FAF6F0;
    }

    @media (max-width: 768px) {
        .dokumentasi-page .page-panel {
            padding: 16px;
        }

        .dokumentasi-page .page-heading .btn-tambah {
            width: 100%;
        }

        .dokumentasi-page .pagination-wrapper {
            justify-content: center;
        }
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const forms = document.querySelectorAll('.form-hapus-dokumentasi');

    forms.forEach(function (form) {

        form.addEventListener('submit', function (event) {

            event.preventDefault();

            const namaDokumentasi = form.dataset.nama;

            Swal.fire({
                title: 'Hapus Dokumentasi?',
                text: `Apakah kamu yakin ingin menghapus dokumentasi "${namaDokumentasi}"?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#AD8039',
                cancelButtonColor: '#777777',
                reverseButtons: true,
                focusCancel: true,
                customClass: {
                    popup: 'bliss-swal-popup',
                    title: 'bliss-swal-title'
                }
            }).then((result) => {

                if (result.isConfirmed) {
                    form.submit();
                }

            });

        });

    });

});
</script>
@endpush
