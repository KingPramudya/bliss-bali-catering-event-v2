@extends('layouts.admin')

@section('title', 'Kategori Produk | Bliss Bali')

@section('content')
<div class="category-management">

    {{-- PAGE HEADING --}}
    <div class="category-heading">
        <div>
            <span class="category-eyebrow">PENGELOLAAN PRODUK</span>
            <h1>Kategori Produk</h1>
            <p>Kelola kategori produk catering Bliss Bali.</p>
        </div>

        <a href="{{ route('admin.kategori.create') }}" class="btn-add-category">
            <i class="bi bi-plus-lg"></i>
            Tambah Kategori
        </a>
    </div>

    {{-- MAIN CONTENT --}}
    <div class="category-panel">

        {{-- NOTIFICATIONS --}}
        @if(session('success'))
            <div class="category-alert success">
                <i class="bi bi-check-circle-fill"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="category-alert error">
                <i class="bi bi-exclamation-circle-fill"></i>
                {{ session('error') }}
            </div>
        @endif

        {{-- TABLE HEADING --}}
        <div class="category-panel-heading">
            <div>
                <h4>Daftar Kategori</h4>
                <p>Informasi kategori produk yang tersimpan dalam sistem.</p>
            </div>

            <div class="category-count">
                <i class="bi bi-grid"></i>
                {{ $kategori->total() }} Kategori
            </div>
        </div>

        {{-- CATEGORY TABLE --}}
        <div class="table-responsive">
            <table class="category-table">

                <thead>
                    <tr>
                        <th width="65">No.</th>
                        <th width="140">Foto</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th width="120">Status</th>
                        <th width="165">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($kategori as $index => $item)
                        <tr>

                            <td class="number-cell">
                                {{ $kategori->firstItem() + $index }}
                            </td>

                            <td class="photo-cell">
                                @if($item->foto)
                                    <img
                                        src="{{ asset('storage/' . $item->foto) }}"
                                        alt="{{ $item->nama_kategori }}"
                                        class="category-photo"
                                    >
                                @else
                                    <div class="category-photo-empty">
                                        <i class="bi bi-image"></i>
                                        <span>No Image</span>
                                    </div>
                                @endif
                            </td>

                            <td>
                                <strong class="category-name">
                                    {{ $item->nama_kategori }}
                                </strong>
                            </td>

                            <td>
                                <div class="category-description"
                                     title="{{ $item->deskripsi }}">
                                    {{ $item->deskripsi ?: '-' }}
                                </div>
                            </td>

                            <td>
                                @if($item->status)
                                    <span class="category-status active">
                                        <span></span>
                                        Aktif
                                    </span>
                                @else
                                    <span class="category-status inactive">
                                        <span></span>
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="category-actions">

                                    <a
                                        href="{{ route('admin.kategori.edit', $item->id) }}"
                                        class="btn-category-edit"
                                        title="Edit kategori"
                                    >
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <form
                                        action="{{ route('admin.kategori.destroy', $item->id) }}"
                                        method="POST"
                                        class="form-hapus-kategori"
                                        data-nama="{{ $item->nama_kategori }}"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn-category-delete"
                                            title="Hapus kategori"
                                        >
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="category-empty-state">

                                    <div class="empty-icon">
                                        <i class="bi bi-grid"></i>
                                    </div>

                                    <h5>Belum Ada Kategori</h5>

                                    <p>
                                        Silakan tambahkan kategori produk
                                        terlebih dahulu.
                                    </p>

                                    <a
                                        href="{{ route('admin.kategori.create') }}"
                                        class="btn-add-category"
                                    >
                                        <i class="bi bi-plus-lg"></i>
                                        Tambah Kategori
                                    </a>

                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- PAGINATION --}}
        @if($kategori->hasPages())
            <div class="category-pagination">
                <div class="pagination-information">
                    Menampilkan {{ $kategori->firstItem() }}–{{ $kategori->lastItem() }}
                    dari {{ $kategori->total() }} kategori
                </div>

                {{ $kategori->links('pagination::bootstrap-5') }}
            </div>
        @endif

    </div>

</div>
@endsection

@push('styles')
<style>

/* =====================================
   CATEGORY MANAGEMENT
===================================== */

.category-management {
    width: 100%;
    font-family: 'Poppins', sans-serif;
    color: #5D4938;
}

/* =====================================
   PAGE HEADING
===================================== */

.category-heading {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    gap: 20px;
    margin-bottom: 28px;
}

.category-eyebrow {
    display: inline-block;
    color: #A77C4E;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1.5px;
    margin-bottom: 7px;
}

.category-heading h1 {
    margin: 0;
    color: #3F493F;
    font-size: 27px;
    font-weight: 700;
}

.category-heading p {
    margin: 7px 0 0;
    color: #8B7968;
    font-size: 12px;
}

/* =====================================
   ADD BUTTON
===================================== */

.btn-add-category {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    padding: 11px 17px;
    color: #FFFFFF;
    background: #A98558;
    border: 1px solid #A98558;
    border-radius: 7px;
    text-decoration: none;
    font-size: 11px;
    font-weight: 600;
    white-space: nowrap;
    transition: .2s ease;
}

.btn-add-category:hover {
    color: #FFFFFF;
    background: #94734C;
    border-color: #94734C;
    transform: translateY(-1px);
}

/* =====================================
   MAIN PANEL
===================================== */

.category-panel {
    width: 100%;
    background: #FFFEFC;
    border: 1px solid #EEE5DA;
    border-radius: 11px;
    overflow: hidden;
    box-shadow: 0 3px 14px rgba(95, 69, 43, .035);
}

/* =====================================
   ALERT
===================================== */

.category-alert {
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 18px 22px 0;
    padding: 12px 15px;
    border-radius: 7px;
    font-size: 11px;
}

.category-alert.success {
    color: #52765D;
    background: #EAF1E8;
    border: 1px solid #D9E5D6;
}

.category-alert.error {
    color: #A65E58;
    background: #F7EAE6;
    border: 1px solid #EBD8D2;
}

/* =====================================
   PANEL HEADING
===================================== */

.category-panel-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    padding: 21px 23px;
    border-bottom: 1px solid #EEE9E1;
}

.category-panel-heading h4 {
    margin: 0 0 5px;
    color: #3F493F;
    font-size: 14px;
    font-weight: 700;
}

.category-panel-heading p {
    margin: 0;
    color: #968A7C;
    font-size: 10px;
}

.category-count {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 8px 12px;
    color: #806747;
    background: #F5EBDD;
    border-radius: 6px;
    font-size: 10px;
    font-weight: 600;
    white-space: nowrap;
}

/* =====================================
   TABLE
===================================== */

.category-table {
    width: 100%;
    min-width: 850px;
    margin: 0;
    border-collapse: collapse;
}

.category-table thead {
    background: #F8F3EC;
}

.category-table th {
    padding: 15px 14px;
    color: #756452;
    font-size: 10px;
    font-weight: 700;
    text-align: left;
    white-space: nowrap;
    border-bottom: 1px solid #EDE3D6;
}

.category-table td {
    padding: 13px 14px;
    color: #65594C;
    font-size: 11px;
    vertical-align: middle;
    border-bottom: 1px solid #F1EBE3;
}

.category-table tbody tr:last-child td {
    border-bottom: none;
}

.category-table tbody tr {
    transition: background .2s ease;
}

.category-table tbody tr:hover {
    background: #FCF8F2;
}

.number-cell {
    color: #968675 !important;
    font-size: 10px !important;
}

/* =====================================
   CATEGORY PHOTO
===================================== */

.photo-cell {
    text-align: center;
}

.category-photo {
    display: block;
    width: 82px;
    height: 62px;
    margin: auto;
    object-fit: cover;
    border-radius: 7px;
    border: 1px solid #EDE3D6;
}

.category-photo-empty {
    width: 82px;
    height: 62px;
    margin: auto;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 3px;
    color: #AA9986;
    background: #F5F0E8;
    border: 1px dashed #DCCDBA;
    border-radius: 7px;
}

.category-photo-empty i {
    font-size: 18px;
}

.category-photo-empty span {
    font-size: 8px;
}

/* =====================================
   CATEGORY INFORMATION
===================================== */

.category-name {
    color: #4C5145;
    font-size: 11px;
    font-weight: 600;
}

.category-description {
    max-width: 280px;
    overflow: hidden;
    color: #897E71;
    font-size: 10px;
    text-overflow: ellipsis;
    white-space: nowrap;
}

/* =====================================
   STATUS
===================================== */

.category-status {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 9px;
    border-radius: 20px;
    font-size: 9px;
    font-weight: 600;
    white-space: nowrap;
}

.category-status span {
    width: 6px;
    height: 6px;
    border-radius: 50%;
}

.category-status.active {
    color: #52765D;
    background: #EAF1E8;
}

.category-status.active span {
    background: #6C9474;
}

.category-status.inactive {
    color: #897B6D;
    background: #F0EBE5;
}

.category-status.inactive span {
    background: #A99A8B;
}

/* =====================================
   ACTION BUTTONS
===================================== */

.category-actions {
    display: flex;
    align-items: center;
    gap: 7px;
}

.category-actions form {
    margin: 0;
}

.btn-category-edit,
.btn-category-delete {
    width: 33px;
    height: 32px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 6px;
    text-decoration: none;
    font-size: 13px;
    transition: .2s ease;
}

.btn-category-edit {
    color: #896C42;
    background: #F6EBD8;
    border: 1px solid #EAD8B9;
}

.btn-category-edit:hover {
    color: #FFFFFF;
    background: #B89563;
    border-color: #B89563;
}

.btn-category-delete {
    color: #A65E58;
    background: #F8EAE6;
    border: 1px solid #EBD8D2;
    cursor: pointer;
}

.btn-category-delete:hover {
    color: #FFFFFF;
    background: #B87970;
    border-color: #B87970;
}

/* =====================================
   EMPTY STATE
===================================== */

.category-empty-state {
    padding: 55px 20px;
    text-align: center;
}

.empty-icon {
    width: 58px;
    height: 58px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
    color: #A98558;
    background: #F5EBDD;
    border-radius: 14px;
    font-size: 24px;
}

.category-empty-state h5 {
    margin-bottom: 7px;
    color: #4C5145;
    font-size: 15px;
    font-weight: 700;
}

.category-empty-state p {
    margin-bottom: 17px;
    color: #968A7C;
    font-size: 11px;
}

/* =====================================
   PAGINATION
===================================== */

.category-pagination {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    padding: 17px 22px;
    border-top: 1px solid #EEE9E1;
}

.pagination-information {
    color: #968A7C;
    font-size: 10px;
}

.category-pagination .pagination {
    margin: 0;
}

.category-pagination .page-link {
    color: #806747;
    background: #FFFEFC;
    border-color: #EDE3D6;
    font-size: 10px;
}

.category-pagination .page-item.active .page-link {
    color: #5D4938;
    background: #F3E2C5;
    border-color: #E6C69F;
}

.category-pagination .page-link:focus {
    box-shadow: 0 0 0 3px rgba(214, 173, 135, .2);
}

/* =====================================
   RESPONSIVE
===================================== */

@media (max-width: 768px) {
    .category-heading {
        align-items: flex-start;
        flex-direction: column;
    }

    .category-heading h1 {
        font-size: 23px;
    }

    .category-panel-heading {
        align-items: flex-start;
        flex-direction: column;
    }

    .category-pagination {
        align-items: flex-start;
        flex-direction: column;
    }
}

</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const forms = document.querySelectorAll('.form-hapus-kategori');

    forms.forEach(function (form) {

        form.addEventListener('submit', function (event) {
            event.preventDefault();

            const namaKategori = form.dataset.nama;

            Swal.fire({
                title: 'Hapus Kategori?',
                text: `Apakah kamu yakin ingin menghapus kategori "${namaKategori}"?`,
                icon: 'warning',

                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',

                confirmButtonColor: '#A98558',
                cancelButtonColor: '#A99A8B',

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
