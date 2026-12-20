
@extends('layouts.admin')

@section('title', 'Paket Catering | Bliss Bali')

@section('content')

<div class="paket-page">

    <!-- HEADER HALAMAN -->
    <div class="page-heading">
        <div class="heading-content">
            <div>
                <span class="page-eyebrow">PENGELOLAAN PRODUK</span>
                <h1>Paket Catering</h1>
                <p>Kelola daftar paket catering Bliss Bali.</p>
            </div>

            <a href="{{ route('admin.paket.create') }}" class="btn-add">
                <i class="bi bi-plus-lg"></i>
                Tambah Paket
            </a>
        </div>
    </div>

    <!-- PANEL DAFTAR PAKET -->
    <div class="page-panel paket-panel">

        <!-- NOTIFIKASI -->
        @if(session('success'))
            <div class="alert alert-success custom-alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger custom-alert">
                <i class="bi bi-exclamation-circle-fill me-2"></i>
                {{ session('error') }}
            </div>
        @endif

        <!-- PANEL HEADER -->
        <div class="table-heading">
            <div class="table-heading-icon">
                <i class="bi bi-box-seam"></i>
            </div>

            <div>
                <h4>Daftar Paket Catering</h4>
                <p>
                    Total <strong>{{ $paket->total() }}</strong> paket tersimpan
                </p>
            </div>
        </div>

        <!-- TABEL -->
        <div class="table-responsive">
            <table class="table paket-table align-middle">

                <thead>
                    <tr>
                        <th width="65">No.</th>
                        <th>Nama Paket</th>
                        <th>Kategori</th>
                        <th>Deskripsi Singkat</th>
                        <th>Isi Menu</th>
                        <th width="115">Status</th>
                        <th width="155">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($paket as $index => $item)

                        <tr>
                            <!-- NOMOR -->
                            <td class="number-cell">
                                {{ $paket->firstItem() + $index }}
                            </td>

                            <!-- NAMA PAKET -->
                            <td>
                                <div class="package-name">
                                    <i class="bi bi-box"></i>
                                    <strong>{{ $item->nama_paket }}</strong>
                                </div>
                            </td>

                            <!-- KATEGORI -->
                            <td>
                                <span class="category-label">
                                    {{ $item->kategori->nama_kategori ?? '-' }}
                                </span>
                            </td>

                            <!-- DESKRIPSI -->
                            <td class="description-cell">
                                <span title="{{ $item->deskripsi_singkat }}">
                                    {{ $item->deskripsi_singkat ?: '-' }}
                                </span>
                            </td>

                            <!-- ISI MENU -->
                            <td>
                                <div class="menu-list">
                                    @forelse($item->itemMenu as $menu)
                                        <span class="menu-badge">
                                            <i class="bi bi-check2"></i>
                                            {{ $menu->nama_menu }}
                                        </span>
                                    @empty
                                        <span class="empty-menu">
                                            Belum ada menu
                                        </span>
                                    @endforelse
                                </div>
                            </td>

                            <!-- STATUS -->
                            <td>
                                @if($item->status)
                                    <span class="status-badge status-active">
                                        <span class="status-dot"></span>
                                        Aktif
                                    </span>
                                @else
                                    <span class="status-badge status-inactive">
                                        <span class="status-dot"></span>
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <!-- AKSI -->
                            <td>
                                <div class="action-buttons">

                                    <a
                                        href="{{ route('admin.paket.edit', $item->id) }}"
                                        class="btn-edit"
                                        title="Edit Paket"
                                    >
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <form
                                        action="{{ route('admin.paket.destroy', $item->id) }}"
                                        method="POST"
                                        class="form-hapus-paket"
                                        data-nama="{{ $item->nama_paket }}"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn-delete"
                                            title="Hapus Paket"
                                        >
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <div class="empty-icon">
                                        <i class="bi bi-box-seam"></i>
                                    </div>

                                    <h5>Belum Ada Paket Catering</h5>

                                    <p>
                                        Silakan tambahkan paket catering terlebih dahulu.
                                    </p>

                                    <a href="{{ route('admin.paket.create') }}" class="btn-add">
                                        <i class="bi bi-plus-lg"></i>
                                        Tambah Paket
                                    </a>
                                </div>
                            </td>
                        </tr>

                    @endforelse
                </tbody>

            </table>
        </div>

        <!-- PAGINATION -->
        @if($paket->hasPages())
            <div class="pagination-wrapper">
                {{ $paket->links() }}
            </div>
        @endif

    </div>

</div>

@endsection

@push('styles')
<style>
    /* ==================================
       FONT DAN DASAR HALAMAN
    ================================== */

    .paket-page {
        font-family: 'Poppins', sans-serif;
        color: #59452B;
    }

    .paket-page * {
        font-family: 'Poppins', sans-serif;
    }

    /* ==================================
       HEADER HALAMAN
    ================================== */

    .paket-page .page-heading {
        margin-bottom: 28px;
    }

    .heading-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        flex-wrap: wrap;
    }

    .paket-page .page-eyebrow {
        font-size: 12px;
        font-weight: 600;
        letter-spacing: .5px;
        color: #8B887D;
    }

    .paket-page .page-heading h1 {
        margin: 7px 0 3px;
        color: #354B3F;
        font-size: 30px;
        font-weight: 700;
    }

    .paket-page .page-heading p {
        margin: 0;
        color: #8B887D;
        font-size: 13px;
    }

    /* ==================================
       TOMBOL TAMBAH
    ================================== */

    .btn-add {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 19px;
        background: #D6AD87;
        border: 1px solid #C99B70;
        border-radius: 7px;
        color: #59452B;
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
        transition: .2s;
    }

    .btn-add:hover {
        background: #C99B70;
        color: #493722;
        transform: translateY(-1px);
    }

    /* ==================================
       PANEL UTAMA
    ================================== */

    .paket-panel {
        padding: 28px;
        background: linear-gradient(135deg, #FFF9F0, #F5E6D0);
        border: 1px solid #D2B48C;
        border-radius: 14px;
        box-shadow: 0 5px 18px rgba(93, 73, 56, .06);
    }

    .custom-alert {
        border-radius: 9px;
        font-size: 12px;
        margin-bottom: 22px;
    }

    /* ==================================
       JUDUL TABEL
    ================================== */

    .table-heading {
        display: flex;
        align-items: center;
        gap: 13px;
        margin-bottom: 24px;
    }

    .table-heading-icon {
        width: 46px;
        height: 46px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        background: #EAD0AE;
        color: #76583D;
        border-radius: 10px;
        font-size: 21px;
    }

    .table-heading h4 {
        margin: 0 0 4px;
        color: #5D4938;
        font-size: 17px;
        font-weight: 600;
    }

    .table-heading p {
        margin: 0;
        color: #917D68;
        font-size: 11px;
    }

    .table-heading strong {
        color: #70583F;
    }

    /* ==================================
       TABEL PAKET
    ================================== */

    .paket-table {
        width: 100%;
        margin-bottom: 0;
        border-collapse: separate;
        border-spacing: 0;
        background: #FFFCF7;
        border: 1px solid #E0CCAE;
        border-radius: 9px;
        overflow: hidden;
        font-size: 12px;
    }

    .paket-table thead th {
        padding: 15px 13px;
        background: #EBD6B9;
        color: #59452B;
        border-bottom: 1px solid #D2B48C;
        border-right: 1px solid #E0CCAE;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .paket-table thead th:last-child {
        border-right: none;
    }

    .paket-table tbody td {
        padding: 15px 13px;
        background: #FFFCF7;
        color: #6D5944;
        border-bottom: 1px solid #EDE0CE;
        border-right: 1px solid #F0E5D7;
        vertical-align: middle;
    }

    .paket-table tbody td:last-child {
        border-right: none;
    }

    .paket-table tbody tr:last-child td {
        border-bottom: none;
    }

    .paket-table tbody tr:hover td {
        background: #FBF1E3;
    }

    .number-cell {
        text-align: center;
        color: #917D68 !important;
        font-weight: 500;
    }

    /* ==================================
       NAMA DAN KATEGORI
    ================================== */

    .package-name {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #5D4938;
        min-width: 150px;
    }

    .package-name i {
        color: #AD895F;
        font-size: 15px;
    }

    .package-name strong {
        font-size: 12px;
        font-weight: 600;
    }

    .category-label {
        display: inline-block;
        padding: 6px 10px;
        background: #F3E5D1;
        color: #795D3D;
        border: 1px solid #E5CFB0;
        border-radius: 5px;
        font-size: 10px;
        white-space: nowrap;
    }

    /* ==================================
       DESKRIPSI
    ================================== */

    .description-cell {
        max-width: 220px;
        min-width: 150px;
    }

    .description-cell span {
        display: block;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        color: #857665;
        font-size: 11px;
    }

    /* ==================================
       ISI MENU
    ================================== */

    .menu-list {
        display: flex;
        flex-wrap: wrap;
        gap: 5px;
        min-width: 160px;
    }

    .menu-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 5px 8px;
        background: #F2E9DC;
        border: 1px solid #E1D1BA;
        border-radius: 5px;
        color: #725A3E;
        font-size: 10px;
    }

    .menu-badge i {
        color: #8B9A73;
    }

    .empty-menu {
        color: #A18B74;
        font-size: 10px;
        font-style: italic;
    }

    /* ==================================
       STATUS
    ================================== */

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 600;
        white-space: nowrap;
    }

    .status-active {
        background: #E8EBDD;
        color: #61704E;
    }

    .status-inactive {
        background: #EFE7DF;
        color: #8A7561;
    }

    .status-dot {
        width: 6px;
        height: 6px;
        background: currentColor;
        border-radius: 50%;
    }

    /* ==================================
       TOMBOL AKSI
    ================================== */

    .action-buttons {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .action-buttons form {
        margin: 0;
    }

    .btn-edit,
    .btn-delete {
        width: 33px;
        height: 33px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 7px;
        text-decoration: none;
        cursor: pointer;
        transition: .2s;
    }

    .btn-edit {
        background: #F4E6D0;
        border: 1px solid #DFC39E;
        color: #896743;
    }

    .btn-edit:hover {
        background: #EAD3B2;
        color: #59452B;
    }

    .btn-delete {
        background: #F8E7E1;
        border: 1px solid #E8C7B9;
        color: #AD6755;
    }

    .btn-delete:hover {
        background: #EED0C5;
        color: #914B3B;
    }

    /* ==================================
       EMPTY STATE
    ================================== */

    .empty-state {
        padding: 55px 20px;
        text-align: center;
    }

    .empty-icon {
        width: 65px;
        height: 65px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        background: #F1E2CD;
        border-radius: 50%;
        color: #987750;
        font-size: 27px;
    }

    .empty-state h5 {
        color: #5D4938;
        font-size: 16px;
        font-weight: 600;
    }

    .empty-state p {
        color: #917D68;
        font-size: 12px;
        margin-bottom: 18px;
    }

    /* ==================================
       PAGINATION
    ================================== */

    .pagination-wrapper {
        display: flex;
        justify-content: flex-end;
        margin-top: 24px;
    }

    .pagination {
        gap: 5px;
        margin-bottom: 0;
    }

    .pagination .page-link {
        border: 1px solid #D8BD99;
        border-radius: 6px;
        background: #FFF9F0;
        color: #70583F;
        font-family: 'Poppins', sans-serif;
        font-size: 11px;
    }

    .pagination .page-item.active .page-link {
        background: #D6AD87;
        border-color: #C99B70;
        color: #59452B;
    }

    .pagination .page-link:hover {
        background: #F0E0C9;
        color: #59452B;
    }

    /* ==================================
       RESPONSIVE
    ================================== */

    @media (max-width: 768px) {
        .paket-panel {
            padding: 18px;
        }

        .paket-page .page-heading h1 {
            font-size: 25px;
        }

        .heading-content {
            align-items: flex-start;
        }

        .btn-add {
            padding: 9px 13px;
        }

        .pagination-wrapper {
            justify-content: center;
        }
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const forms = document.querySelectorAll('.form-hapus-paket');

    forms.forEach(function (form) {

        form.addEventListener('submit', function (event) {

            event.preventDefault();

            const namaPaket = form.dataset.nama;

            Swal.fire({
                title: 'Hapus Paket Catering?',
                text: `Apakah kamu yakin ingin menghapus paket "${namaPaket}"?`,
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
