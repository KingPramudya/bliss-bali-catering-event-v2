
@extends('layouts.admin')

@section('title', 'Komentar Pelanggan | Bliss Bali')

@section('content')

<div class="komentar-page">

    <div class="page-heading">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <span class="page-eyebrow">PENGELOLAAN KONTEN</span>
                <h1 class="page-title mt-2">Komentar Pelanggan</h1>
                <p>Kelola komentar dan ulasan pelanggan Bliss Bali.</p>
            </div>

            <a href="{{ route('admin.komentar.create') }}" class="btn-tambah">
                <span>+</span> Tambah Komentar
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
                <h4>Daftar Komentar Pelanggan</h4>
                <p>Total <strong>{{ $komentar->total() }}</strong> komentar tersimpan</p>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table komentar-table align-middle">
                <thead>
                    <tr>
                        <th width="65">No.</th>
                        <th width="210">Nama Pelanggan</th>
                        <th>Isi Komentar</th>
                        <th width="115">Status</th>
                        <th width="155" class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($komentar as $index => $item)
                        <tr>
                            <td class="text-muted">
                                {{ $komentar->firstItem() + $index }}
                            </td>

                            <td>
                                <span class="nama-pelanggan">
                                    {{ $item->nama_pelanggan }}
                                </span>
                            </td>

                            <td>
                                <div class="isi-komentar" title="{{ $item->isi_komentar }}">
                                    {{ $item->isi_komentar }}
                                </div>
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
                                        href="{{ route('admin.komentar.edit', $item->id) }}"
                                        class="btn-action btn-edit"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.komentar.destroy', $item->id) }}"
                                        method="POST"
                                        class="form-hapus-komentar"
                                        data-nama="{{ $item->nama_pelanggan }}"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-action btn-hapus">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <div class="empty-icon">“</div>
                                    <h5>Belum Ada Komentar Pelanggan</h5>
                                    <p>
                                        Silakan tambahkan komentar pelanggan terlebih dahulu.
                                    </p>

                                    <a href="{{ route('admin.komentar.create') }}" class="btn-tambah">
                                        <span>+</span> Tambah Komentar
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($komentar->hasPages())
            <div class="pagination-wrapper">
                {{ $komentar->links() }}
            </div>
        @endif

    </div>

</div>

@endsection

@push('styles')
<style>
    .komentar-page {
        font-family: 'Poppins', sans-serif;
        color: #59452B;
    }

    .komentar-page .page-heading {
        background: #FDF5E8;
    }

    .komentar-page .page-title,
    .komentar-page h1,
    .komentar-page h2,
    .komentar-page h3,
    .komentar-page h4,
    .komentar-page h5,
    .komentar-page p,
    .komentar-page span,
    .komentar-page a,
    .komentar-page button,
    .komentar-page table {
        font-family: 'Poppins', sans-serif;
    }

    .komentar-page .page-eyebrow {
        color: #AD8039;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 1.5px;
    }

    .komentar-page .page-heading p {
        color: #927D65;
        font-size: 13px;
        margin-top: 5px;
    }

    .komentar-page .btn-tambah {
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

    .komentar-page .btn-tambah:hover {
        background: #C99B6F;
        border-color: #B88A5F;
        color: #fff;
        transform: translateY(-1px);
    }

    .komentar-page .btn-tambah span {
        font-size: 18px;
        line-height: 1;
    }

    .komentar-page .page-panel {
        padding: 25px;
        background: #fffdf9;
        border: 1px solid #E9D9C4;
        border-radius: 13px;
        box-shadow: 0 3px 12px rgba(100, 72, 39, 0.04);
    }

    .komentar-page .custom-alert {
        border: none;
        border-radius: 8px;
        font-size: 12px;
        margin-bottom: 20px;
    }

    .komentar-page .section-header {
        margin-bottom: 22px;
    }

    .komentar-page .section-header h4 {
        color: #59452B;
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .komentar-page .section-header p {
        color: #9A8872;
        font-size: 11px;
        margin-bottom: 0;
    }

    .komentar-page .section-header strong {
        color: #AD8039;
        font-weight: 600;
    }

    .komentar-page .table-responsive {
        border: 1px solid #EADCC9;
        border-radius: 9px;
    }

    .komentar-page .komentar-table {
        width: 100%;
        min-width: 750px;
        margin-bottom: 0;
        border-collapse: separate;
        border-spacing: 0;
    }

    .komentar-page .komentar-table thead th {
        padding: 15px 13px;
        background: #F5E8D6;
        color: #735B3D;
        border-bottom: 1px solid #E5D2B8;
        border-top: none;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .komentar-page .komentar-table tbody td {
        padding: 15px 13px;
        color: #6F5A42;
        border-bottom: 1px solid #F0E7DC;
        font-size: 11px;
        vertical-align: middle;
    }

    .komentar-page .komentar-table tbody tr:last-child td {
        border-bottom: none;
    }

    .komentar-page .komentar-table tbody tr:hover {
        background: #FFFAF3;
    }

    .komentar-page .nama-pelanggan {
        color: #59452B;
        font-size: 11px;
        font-weight: 600;
    }

    .komentar-page .isi-komentar {
        max-width: 400px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        color: #927D65;
        font-size: 11px;
    }

    .komentar-page .status-badge {
        display: inline-block;
        padding: 5px 11px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 500;
        white-space: nowrap;
    }

    .komentar-page .status-aktif {
        background: #E5F0E5;
        color: #557B55;
    }

    .komentar-page .status-nonaktif {
        background: #F0ECE7;
        color: #82786D;
    }

    .komentar-page .action-buttons {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
    }

    .komentar-page .action-buttons form {
        margin: 0;
    }

    .komentar-page .btn-action {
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

    .komentar-page .btn-edit {
        background: #F5E5C9;
        color: #89652F;
    }

    .komentar-page .btn-edit:hover {
        background: #EBD4AB;
        color: #6D4D20;
    }

    .komentar-page .btn-hapus {
        background: #F7E4DF;
        color: #A45F50;
    }

    .komentar-page .btn-hapus:hover {
        background: #EED0C8;
        color: #874538;
    }

    .komentar-page .empty-state {
        padding: 55px 20px;
        text-align: center;
    }

    .komentar-page .empty-icon {
        display: flex;
        width: 55px;
        height: 55px;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        border-radius: 50%;
        background: #F5E8D6;
        color: #AD8039;
        font-size: 35px;
    }

    .komentar-page .empty-state h5 {
        color: #59452B;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 7px;
    }

    .komentar-page .empty-state p {
        color: #9A8872;
        font-size: 11px;
        margin-bottom: 18px;
    }

    .komentar-page .pagination-wrapper {
        display: flex;
        justify-content: flex-end;
        margin-top: 22px;
    }

    .komentar-page .pagination {
        margin-bottom: 0;
        gap: 4px;
    }

    .komentar-page .page-link {
        border: 1px solid #E9D9C4;
        border-radius: 6px !important;
        color: #806B52;
        font-size: 11px;
    }

    .komentar-page .page-item.active .page-link {
        background: #D6AD87;
        border-color: #D6AD87;
        color: #59452B;
    }

    .komentar-page .page-item.disabled .page-link {
        color: #B9AA98;
        background: #FAF6F0;
    }

    @media (max-width: 768px) {
        .komentar-page .page-panel {
            padding: 16px;
        }

        .komentar-page .page-heading .btn-tambah {
            width: 100%;
        }

        .komentar-page .pagination-wrapper {
            justify-content: center;
        }
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.form-hapus-komentar').forEach(function (form) {

        form.addEventListener('submit', function (event) {
            event.preventDefault();

            const nama = form.dataset.nama;

            Swal.fire({
                title: 'Hapus Komentar?',
                text: `Apakah kamu yakin ingin menghapus komentar dari "${nama}"?`,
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
