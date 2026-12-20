@extends('layouts.admin')

@section('title', 'Isi Menu | Bliss Bali')

@section('content')

<div class="isi-menu-page">

    <!-- HEADER HALAMAN -->
    <div class="page-heading">
        <div class="heading-content">
            <div>
                <span class="page-eyebrow">PENGELOLAAN PRODUK</span>
                <h1>Isi Menu</h1>
                <p>Kelola daftar item menu untuk paket catering Bliss Bali.</p>
            </div>

            <a href="{{ route('admin.menu.create') }}" class="btn-add-menu">
                <i class="bi bi-plus-lg"></i>
                Tambah Menu
            </a>
        </div>
    </div>

    <!-- NOTIFIKASI -->
    @if(session('success'))
        <div class="menu-alert success-alert">
            <i class="bi bi-check-circle-fill"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="menu-alert error-alert">
            <i class="bi bi-exclamation-circle-fill"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- PANEL DAFTAR MENU -->
    <div class="menu-panel">

        <!-- PANEL HEADER -->
        <div class="panel-heading">
            <div class="panel-heading-left">
                <div class="panel-icon">
                    <i class="bi bi-card-list"></i>
                </div>

                <div>
                    <h3>Daftar Isi Menu</h3>
                    <p>Total <strong>{{ $menu->total() }}</strong> item menu tersimpan</p>
                </div>
            </div>

            <div class="total-menu">
                <i class="bi bi-list-check"></i>
                {{ $menu->total() }} Menu
            </div>
        </div>

        <!-- TABEL -->
        <div class="table-responsive">
            <table class="menu-table">
                <thead>
                    <tr>
                        <th width="65">No.</th>
                        <th>Nama Menu</th>
                        <th>Deskripsi</th>
                        <th width="130">Status</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($menu as $index => $item)
                        <tr>

                            <!-- NOMOR -->
                            <td class="number-column">
                                {{ $menu->firstItem() + $index }}
                            </td>

                            <!-- NAMA MENU -->
                            <td>
                                <div class="menu-name">
                                    <div class="menu-name-icon">
                                        <i class="bi bi-egg-fried"></i>
                                    </div>

                                    <strong>{{ $item->nama_menu }}</strong>
                                </div>
                            </td>

                            <!-- DESKRIPSI -->
                            <td>
                                <div class="menu-description"
                                     title="{{ $item->deskripsi }}">
                                    {{ $item->deskripsi ?: '-' }}
                                </div>
                            </td>

                            <!-- STATUS -->
                            <td>
                                @if($item->status)
                                    <span class="status-badge active">
                                        <span class="status-dot"></span>
                                        Aktif
                                    </span>
                                @else
                                    <span class="status-badge inactive">
                                        <span class="status-dot"></span>
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <!-- AKSI -->
                            <td>
                                <div class="action-buttons">

                                    <a
                                        href="{{ route('admin.menu.edit', $item->id) }}"
                                        class="btn-action edit"
                                        title="Edit Menu"
                                    >
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <form
                                        action="{{ route('admin.menu.destroy', $item->id) }}"
                                        method="POST"
                                        class="form-hapus-menu"
                                        data-nama="{{ $item->nama_menu }}"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn-action delete"
                                            title="Hapus Menu"
                                        >
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5">
                                <div class="empty-menu">
                                    <div class="empty-menu-icon">
                                        <i class="bi bi-card-list"></i>
                                    </div>

                                    <h4>Belum Ada Isi Menu</h4>

                                    <p>
                                        Belum ada item menu yang tersimpan.
                                        Silakan tambahkan item menu terlebih dahulu.
                                    </p>

                                    <a href="{{ route('admin.menu.create') }}"
                                       class="btn-add-menu empty-add-button">
                                        <i class="bi bi-plus-lg"></i>
                                        Tambah Menu
                                    </a>
                                </div>
                            </td>
                        </tr>

                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- PAGINATION -->
        @if($menu->hasPages())
            <div class="menu-pagination">
                {{ $menu->links() }}
            </div>
        @endif

    </div>

</div>

@endsection

@push('styles')
<style>

    /* =================================
       GLOBAL HALAMAN
    ================================= */

    .isi-menu-page,
    .isi-menu-page * {
        font-family: 'Poppins', sans-serif !important;
    }

    .isi-menu-page {
        width: 100%;
        color: #59452B;
    }

    /* =================================
       HEADER
    ================================= */

    .isi-menu-page .page-heading {
        margin-bottom: 28px;
    }

    .heading-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        flex-wrap: wrap;
    }

    .isi-menu-page .page-eyebrow {
        color: #918170;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: .5px;
    }

    .isi-menu-page .page-heading h1 {
        margin: 7px 0 3px;
        color: #354B3F;
        font-size: 30px;
        font-weight: 700;
    }

    .isi-menu-page .page-heading p {
        margin: 0;
        color: #8B7968;
        font-size: 13px;
    }

    /* =================================
       TOMBOL TAMBAH
    ================================= */

    .btn-add-menu {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 11px 19px;
        background: #D6AD87;
        border: 1px solid #C99B70;
        border-radius: 8px;
        color: #59452B;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        transition: .2s ease;
        white-space: nowrap;
    }

    .btn-add-menu:hover {
        background: #C99B70;
        border-color: #B98D5E;
        color: #493722;
        transform: translateY(-1px);
    }

    /* =================================
       ALERT
    ================================= */

    .menu-alert {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 13px 16px;
        margin-bottom: 20px;
        border-radius: 8px;
        font-size: 12px;
    }

    .success-alert {
        background: #EEF1E7;
        border: 1px solid #D0D9C5;
        color: #536B4D;
    }

    .error-alert {
        background: #F8E9E3;
        border: 1px solid #E8C8BA;
        color: #A65343;
    }

    .menu-alert i {
        font-size: 17px;
    }

    /* =================================
       PANEL
    ================================= */

    .menu-panel {
        padding: 28px 30px;
        background: linear-gradient(
            135deg,
            #FFF9F0,
            #F5E6D0
        );
        border: 1px solid #D2B48C;
        border-radius: 14px;
        box-shadow: 0 5px 18px rgba(93, 73, 56, .05);
    }

    /* =================================
       PANEL HEADER
    ================================= */

    .panel-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
        flex-wrap: wrap;
    }

    .panel-heading-left {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .panel-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #EAD4B5;
        border-radius: 11px;
        color: #806044;
        font-size: 22px;
    }

    .panel-heading h3 {
        margin: 0 0 4px;
        color: #5D4938;
        font-size: 17px;
        font-weight: 600;
    }

    .panel-heading p {
        margin: 0;
        color: #99836D;
        font-size: 11px;
    }

    .panel-heading p strong {
        color: #74563A;
        font-weight: 600;
    }

    .total-menu {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 13px;
        background: #F2E3CD;
        border: 1px solid #E1CBAA;
        border-radius: 7px;
        color: #806044;
        font-size: 11px;
        font-weight: 600;
    }

    /* =================================
       TABLE
    ================================= */

    .table-responsive {
        border: 1px solid #DCC8AA;
        border-radius: 10px;
        overflow-x: auto;
        background: #FFFCF7;
    }

    .menu-table {
        width: 100%;
        min-width: 720px;
        border-collapse: collapse;
        margin: 0;
        font-size: 12px;
    }

    .menu-table thead th {
        padding: 16px 14px;
        background: #EAD7BC;
        border-right: 1px solid #DDC5A4;
        border-bottom: 1px solid #D2B48C;
        color: #5D4938;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .menu-table thead th:last-child {
        border-right: none;
    }

    .menu-table tbody td {
        padding: 16px 14px;
        border-right: 1px solid #E9DECF;
        border-bottom: 1px solid #E9DECF;
        color: #6C5945;
        vertical-align: middle;
    }

    .menu-table tbody tr:last-child td {
        border-bottom: none;
    }

    .menu-table tbody td:last-child {
        border-right: none;
    }

    .menu-table tbody tr {
        transition: background .2s ease;
    }

    .menu-table tbody tr:hover {
        background: #FBF3E7;
    }

    .number-column {
        text-align: center;
        color: #8B7968 !important;
        font-size: 12px;
    }

    /* =================================
       NAMA MENU
    ================================= */

    .menu-name {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 180px;
    }

    .menu-name-icon {
        width: 34px;
        height: 34px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        background: #F0E2CC;
        color: #96734D;
        font-size: 16px;
    }

    .menu-name strong {
        color: #59452B;
        font-size: 12px;
        font-weight: 600;
    }

    /* =================================
       DESKRIPSI
    ================================= */

    .menu-description {
        max-width: 310px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        color: #8B7968;
        font-size: 11px;
    }

    /* =================================
       STATUS
    ================================= */

    .status-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 600;
        white-space: nowrap;
    }

    .status-badge.active {
        background: #EDF0E6;
        color: #63724F;
    }

    .status-badge.inactive {
        background: #ECE9E5;
        color: #82786D;
    }

    .status-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    /* =================================
       TOMBOL AKSI
    ================================= */

    .action-buttons {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .action-buttons form {
        margin: 0;
    }

    .btn-action {
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        font-size: 14px;
        text-decoration: none;
        cursor: pointer;
        transition: .2s;
    }

    .btn-action.edit {
        background: #F4E7D2;
        border: 1px solid #DCC49E;
        color: #967044;
    }

    .btn-action.edit:hover {
        background: #EAD4B5;
        color: #74532F;
    }

    .btn-action.delete {
        background: #F5E7E1;
        border: 1px solid #E4C9BD;
        color: #B66D5D;
    }

    .btn-action.delete:hover {
        background: #EBD2C9;
        color: #984D40;
    }

    /* =================================
       EMPTY STATE
    ================================= */

    .empty-menu {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 55px 20px;
        text-align: center;
    }

    .empty-menu-icon {
        width: 65px;
        height: 65px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 16px;
        border-radius: 18px;
        background: #F0E2CC;
        color: #96734D;
        font-size: 28px;
    }

    .empty-menu h4 {
        margin-bottom: 7px;
        color: #5D4938;
        font-size: 16px;
        font-weight: 600;
    }

    .empty-menu p {
        max-width: 400px;
        margin-bottom: 20px;
        color: #99836D;
        font-size: 12px;
        line-height: 1.7;
    }

    .empty-add-button {
        padding: 10px 17px;
    }

    /* =================================
       PAGINATION
    ================================= */

    .menu-pagination {
        display: flex;
        justify-content: flex-end;
        margin-top: 24px;
    }

    .menu-pagination nav {
        display: flex;
        justify-content: flex-end;
    }

    .menu-pagination .pagination {
        margin: 0;
        gap: 5px;
    }

    .menu-pagination .page-link {
        border: 1px solid #DCC8AA;
        border-radius: 6px;
        background: #FFFCF7;
        color: #806044;
        font-size: 11px;
        font-family: 'Poppins', sans-serif !important;
    }

    .menu-pagination .page-item.active .page-link {
        background: #D6AD87;
        border-color: #C99B70;
        color: #59452B;
    }

    .menu-pagination .page-item.disabled .page-link {
        background: #F2E9DC;
        color: #B2A18C;
    }

    /* =================================
       RESPONSIVE
    ================================= */

    @media (max-width: 768px) {
        .menu-panel {
            padding: 20px;
        }

        .heading-content {
            align-items: flex-start;
        }

        .heading-content .btn-add-menu {
            width: 100%;
        }

        .panel-heading {
            align-items: flex-start;
        }

        .total-menu {
            margin-left: 62px;
        }

        .menu-pagination {
            justify-content: center;
        }
    }

    @media (max-width: 480px) {
        .menu-panel {
            padding: 15px;
        }

        .panel-heading h3 {
            font-size: 15px;
        }

        .panel-icon {
            width: 42px;
            height: 42px;
        }
    }

</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const forms = document.querySelectorAll('.form-hapus-menu');

    forms.forEach(function (form) {

        form.addEventListener('submit', function (event) {

            event.preventDefault();

            const namaMenu = form.dataset.nama;

            Swal.fire({
                title: 'Hapus Item Menu?',
                text: `Apakah kamu yakin ingin menghapus menu "${namaMenu}"?`,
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
