@extends('layouts.admin')

@section('title', 'Manajemen Pesanan - Admin Bliss Bali')

@section('content')

<div class="order-management">

    {{-- PAGE HEADER --}}
    <div class="management-heading">
        <div>
            <div class="heading-breadcrumb">
                <i class="bi bi-grid-1x2"></i>
                <span>Dashboard</span>
                <i class="bi bi-chevron-right"></i>
                <span>Manajemen Pesanan</span>
            </div>

            <h1>Manajemen Pesanan</h1>

            <p>
                Pantau, kelola, dan konfirmasi pesanan pelanggan Bliss Bali.
            </p>
        </div>

        <a href="{{ route('admin.pesanan.create') }}" class="btn-add-order">
            <i class="bi bi-plus-lg"></i>
            Tambah Pesanan
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="order-alert success">
            <i class="bi bi-check-circle-fill"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div class="order-alert error">
            <i class="bi bi-exclamation-circle-fill"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="order-alert error">
            <i class="bi bi-exclamation-circle-fill"></i>
            <div>
                <strong>Terjadi kesalahan:</strong>
                <ul class="mb-0 mt-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- STATISTIK PESANAN --}}
    <div class="order-statistics">

        <div class="stat-card">
            <div class="stat-information">
                <span>Total Pesanan</span>
                <h3>{{ number_format($totalPesanan, 0, ',', '.') }}</h3>
                <small>Seluruh pesanan tercatat</small>
            </div>

            <div class="stat-icon total">
                <i class="bi bi-receipt"></i>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-information">
                <span>Menunggu Konfirmasi</span>
                <h3>{{ number_format($menungguKonfirmasi, 0, ',', '.') }}</h3>
                <small>Memerlukan tindak lanjut</small>
            </div>

            <div class="stat-icon waiting">
                <i class="bi bi-clock-history"></i>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-information">
                <span>Dikonfirmasi</span>
                <h3>{{ number_format($dikonfirmasi, 0, ',', '.') }}</h3>
                <small>Pesanan telah dikonfirmasi</small>
            </div>

            <div class="stat-icon confirmed">
                <i class="bi bi-check-circle"></i>
            </div>
        </div>

    </div>

    {{-- DAFTAR PESANAN --}}
    <div class="order-content-card">

        <div class="content-card-header">
            <div>
                <h4>Daftar Pesanan</h4>
                <p>Informasi pesanan pelanggan yang tersimpan dalam sistem.</p>
            </div>

            <div class="data-count">
                <i class="bi bi-list-ul"></i>
                {{ $pesanan->total() }} Data
            </div>
        </div>

        <div class="table-responsive">

            <table class="order-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Pesanan</th>
                        <th>Informasi Pelanggan</th>
                        <th>Jenis Acara</th>
                        <th>Tanggal Acara</th>
                        <th>Jumlah Paket</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($pesanan as $index => $item)

                        <tr>

                            <td class="number-cell">
                                {{ $pesanan->firstItem() + $index }}
                            </td>

                            <td>
                                <span class="order-code">
                                    {{ $item->kode_pesanan ?? 'Belum tersedia' }}
                                </span>
                            </td>

                            <td>
                                <div class="customer-information">
                                    <strong>{{ $item->nama_pelanggan }}</strong>

                                    <span>
                                        <i class="bi bi-whatsapp"></i>
                                        {{ $item->no_whatsapp }}
                                    </span>
                                </div>
                            </td>

                            <td>
                                <span class="event-information">
                                    {{ $item->jenis_acara }}
                                </span>
                            </td>

                            <td class="date-cell">
                                {{ $item->tanggal_acara->format('d M Y') }}
                            </td>

                            <td>
                                <span class="package-count">
                                    {{ $item->detailPesanan->sum('jumlah') }} paket
                                </span>
                            </td>

                            {{-- STATUS --}}
                            <td>
                                @switch($item->status)

                                    @case('menunggu_konfirmasi')
                                        <span class="status-badge waiting">
                                            <span class="status-indicator"></span>
                                            Menunggu
                                        </span>
                                        @break

                                    @case('dikonfirmasi')
                                        <span class="status-badge confirmed">
                                            <span class="status-indicator"></span>
                                            Dikonfirmasi
                                        </span>
                                        @break

                                    @case('ditolak')
                                        <span class="status-badge rejected">
                                            <span class="status-indicator"></span>
                                            Ditolak
                                        </span>
                                        @break

                                    @case('dibatalkan')
                                        <span class="status-badge cancelled">
                                            <span class="status-indicator"></span>
                                            Dibatalkan
                                        </span>
                                        @break

                                    @case('selesai')
                                        <span class="status-badge completed">
                                            <span class="status-indicator"></span>
                                            Selesai
                                        </span>
                                        @break

                                    @default
                                        <span class="status-badge cancelled">
                                            Tidak diketahui
                                        </span>

                                @endswitch
                            </td>

                            {{-- AKSI --}}
                            <td>
                                <div class="table-actions">

                                    @if ($item->status === 'menunggu_konfirmasi')

                                        <form
                                            action="{{ route('admin.pesanan.konfirmasi', $item->id) }}"
                                            method="POST"
                                            class="form-konfirmasi-pesanan"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <button
                                                type="submit"
                                                class="action-button confirm-action"
                                                title="Konfirmasi pesanan"
                                            >
                                                <i class="bi bi-check-lg"></i>
                                                Konfirmasi
                                            </button>
                                        </form>

                                    @endif

                                    <a
                                        href="{{ route('admin.pesanan.show', $item->id) }}"
                                        class="action-button detail-action"
                                        title="Detail pesanan"
                                    >
                                        <i class="bi bi-eye"></i>
                                        Detail
                                    </a>

                                    <a
                                        href="{{ route('admin.pesanan.edit', $item->id) }}"
                                        class="action-button edit-action"
                                        title="Edit pesanan"
                                    >
                                        <i class="bi bi-pencil"></i>
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.pesanan.destroy', $item->id) }}"
                                        method="POST"
                                        class="form-hapus-pesanan"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="action-button delete-action"
                                            title="Hapus pesanan"
                                        >
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8">
                                <div class="empty-state">
                                    <div class="empty-state-icon">
                                        <i class="bi bi-inbox"></i>
                                    </div>

                                    <h5>Belum Ada Pesanan</h5>

                                    <p>
                                        Belum ada data pesanan pelanggan yang tersimpan.
                                    </p>

                                    <a
                                        href="{{ route('admin.pesanan.create') }}"
                                        class="btn-add-order"
                                    >
                                        <i class="bi bi-plus-lg"></i>
                                        Tambah Pesanan Pertama
                                    </a>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        @if ($pesanan->hasPages())
            <div class="order-pagination">
                <div class="pagination-information">
                    Menampilkan {{ $pesanan->firstItem() }}–{{ $pesanan->lastItem() }}
                    dari {{ $pesanan->total() }} pesanan
                </div>

                {{ $pesanan->links('pagination::bootstrap-5') }}
            </div>
        @endif

    </div>

</div>

@endsection

@push('styles')
<style>

/* =========================================
   PAGE BASE
========================================= */

.order-management {
    width: 100%;
    font-family: 'Poppins', sans-serif;
    color: #5D4938;
}

.order-management .management-heading {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    flex-wrap: wrap;
    gap: 20px;
    margin: 4px 0 27px;
}

.heading-breadcrumb {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 11px;
    color: #9A8A79;
    font-size: 10px;
    font-weight: 500;
}

.heading-breadcrumb i {
    font-size: 11px;
}

.management-heading h1 {
    margin: 0;
    color: #5D4938;
    font-family: 'Poppins', sans-serif;
    font-size: 25px;
    font-weight: 700;
    letter-spacing: -.5px;
}

.management-heading p {
    margin: 6px 0 0;
    color: #8B7968;
    font-size: 12px;
}

/* =========================================
   ADD BUTTON
========================================= */

.btn-add-order {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 39px;
    padding: 9px 16px;
    color: #FFFFFF;
    background: #B88F60;
    border: 1px solid #B88F60;
    border-radius: 7px;
    font-size: 11px;
    font-weight: 600;
    text-decoration: none;
    transition: .2s ease;
}

.btn-add-order:hover {
    color: #FFFFFF;
    background: #98734D;
    border-color: #98734D;
}

/* =========================================
   ALERT
========================================= */

.order-alert {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 12px 15px;
    margin-bottom: 18px;
    border-radius: 7px;
    font-size: 11px;
}

.order-alert.success {
    color: #52765D;
    background: #EAF4ED;
    border: 1px solid #D1E6D7;
}

.order-alert.error {
    color: #A33B46;
    background: #FBEDEE;
    border: 1px solid #F0D5D8;
}

.order-alert i {
    font-size: 15px;
}

/* =========================================
   STATISTICS
========================================= */

.order-statistics {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 25px;
}

.stat-card {
    min-height: 112px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    padding: 19px 20px;
    background: #FFFFFF;
    border: 1px solid #EDE3D6;
    border-radius: 9px;
    box-shadow: 0 2px 7px rgba(43, 62, 49, .025);
}

.stat-information {
    min-width: 0;
}

.stat-information > span {
    display: block;
    color: #887866;
    font-size: 11px;
    font-weight: 500;
}

.stat-information h3 {
    margin: 5px 0 3px;
    color: #5D4938;
    font-family: 'Poppins', sans-serif;
    font-size: 26px;
    font-weight: 700;
    line-height: 1.2;
}

.stat-information small {
    color: #B1A394;
    font-size: 9px;
}

.stat-icon {
    width: 43px;
    height: 43px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    border-radius: 9px;
    font-size: 19px;
}

.stat-icon.total {
    color: #A77C4E;
    background: #F4E8D8;
}

.stat-icon.waiting {
    color: #A77C4E;
    background: #FBF1DF;
}

.stat-icon.confirmed {
    color: #52765D;
    background: #EAF1E8;
}

/* =========================================
   CONTENT CARD
========================================= */

.order-content-card {
    background: #FFFFFF;
    border: 1px solid #EDE3D6;
    border-radius: 9px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(43, 62, 49, .025);
}

.content-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    padding: 20px 22px;
    border-bottom: 1px solid #EEE5DA;
}

.content-card-header h4 {
    margin: 0;
    color: #5D4938;
    font-family: 'Poppins', sans-serif;
    font-size: 14px;
    font-weight: 700;
}

.content-card-header p {
    margin: 5px 0 0;
    color: #9A8A79;
    font-size: 10px;
}

.data-count {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 7px 10px;
    color: #A77C4E;
    background: #F4E8D8;
    border-radius: 6px;
    font-size: 10px;
    font-weight: 600;
    white-space: nowrap;
}

/* =========================================
   TABLE
========================================= */

.order-table {
    width: 100%;
    border-collapse: collapse;
    font-family: 'Poppins', sans-serif;
    font-size: 11px;
    color: #756452;
}

.order-table thead th {
    padding: 14px 13px;
    color: #796A59;
    background: #FAF6F0;
    border-bottom: 1px solid #EEE5DA;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.order-table tbody td {
    padding: 16px 13px;
    border-bottom: 1px solid #F1EAE1;
    vertical-align: middle;
}

.order-table tbody tr:last-child td {
    border-bottom: none;
}

.order-table tbody tr {
    transition: background .15s ease;
}

.order-table tbody tr:hover {
    background: #FEFCF8;
}

.number-cell {
    color: #AA9B8B;
    font-size: 10px;
}

.order-code {
    color: #5D4938;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.customer-information {
    min-width: 135px;
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.customer-information strong {
    color: #5D4938;
    font-size: 11px;
    font-weight: 600;
}

.customer-information span {
    color: #A59686;
    font-size: 9px;
    white-space: nowrap;
}

.customer-information span i {
    color: #4B9B6C;
}

.event-information {
    color: #756452;
    font-weight: 500;
}

.date-cell {
    white-space: nowrap;
}

.package-count {
    color: #A77C4E;
    font-weight: 600;
    white-space: nowrap;
}

/* =========================================
   STATUS
========================================= */

.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 9px;
    border-radius: 20px;
    font-size: 9px;
    font-weight: 600;
    white-space: nowrap;
}

.status-indicator {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
}

.status-badge.waiting {
    color: #98713D;
    background: #FBF0D9;
}

.status-badge.confirmed {
    color: #52765D;
    background: #EAF1E8;
}

.status-badge.rejected {
    color: #A65E58;
    background: #F7EAE6;
}

.status-badge.cancelled {
    color: #737B83;
    background: #EDF0F2;
}

.status-badge.completed {
    color: #78634D;
    background: #E8F0FC;
}

/* =========================================
   ACTIONS
========================================= */

.table-actions {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 5px;
    min-width: 115px;
}

.table-actions form {
    display: inline-flex;
    margin: 0;
}

.action-button {
    min-height: 29px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    padding: 5px 8px;
    border: 1px solid transparent;
    border-radius: 5px;
    font-family: 'Poppins', sans-serif;
    font-size: 9px;
    font-weight: 600;
    text-decoration: none;
    white-space: nowrap;
    cursor: pointer;
    transition: .2s ease;
}

.action-button i {
    font-size: 11px;
}

.confirm-action {
    color: #52765D;
    background: #EAF1E8;
    border-color: #D9E5D6;
}

.confirm-action:hover {
    color: #FFFFFF;
    background: #52765D;
}

.detail-action {
    color: #78634D;
    background: #F0EBE3;
    border-color: #E5D9C9;
}

.detail-action:hover {
    color: #FFFFFF;
    background: #78634D;
}

.edit-action {
    color: #98713D;
    background: #FBF0D9;
    border-color: #EEDDBD;
}

.edit-action:hover {
    color: #FFFFFF;
    background: #A77C4E;
}

.delete-action {
    width: 30px;
    color: #A65E58;
    background: #F7EAE6;
    border-color: #EBD8D2;
}

.delete-action:hover {
    color: #FFFFFF;
    background: #A65E58;
}

/* =========================================
   EMPTY STATE
========================================= */

.empty-state {
    padding: 55px 20px;
    text-align: center;
}

.empty-state-icon {
    margin-bottom: 13px;
    color: #A77C4E;
    font-size: 38px;
}

.empty-state h5 {
    margin-bottom: 7px;
    color: #5D4938;
    font-size: 15px;
    font-weight: 700;
}

.empty-state p {
    margin-bottom: 18px;
    color: #9A8A79;
    font-size: 11px;
}

/* =========================================
   PAGINATION
========================================= */

.order-pagination {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    padding: 15px 20px;
    border-top: 1px solid #EEE5DA;
}

.pagination-information {
    color: #9A8A79;
    font-size: 10px;
}

.order-pagination .pagination {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    font-size: 10px;
}

.order-pagination .page-link {
    color: #A77C4E;
    border-color: #E3E9E2;
}

.order-pagination .active > .page-link {
    color: #FFFFFF;
    background: #A77C4E;
    border-color: #A77C4E;
}

/* =========================================
   RESPONSIVE
========================================= */

@media (max-width: 1100px) {
    .order-statistics {
        gap: 10px;
    }

    .stat-card {
        padding: 15px;
    }
}

@media (max-width: 768px) {
    .order-statistics {
        grid-template-columns: 1fr;
    }

    .management-heading {
        align-items: flex-start;
        flex-direction: column;
    }

    .order-table {
        min-width: 1050px;
    }

    .order-pagination {
        justify-content: center;
    }
}

</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    // KONFIRMASI PESANAN
    document.querySelectorAll('.form-konfirmasi-pesanan').forEach(form => {

        form.addEventListener('submit', function (event) {
            event.preventDefault();

            Swal.fire({
                title: 'Konfirmasi Pesanan?',
                text: 'Status pesanan akan diubah menjadi Dikonfirmasi.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#52765D',
                cancelButtonColor: '#8B7968',
                confirmButtonText: 'Ya, Konfirmasi',
                cancelButtonText: 'Batal'
            }).then(result => {

                if (result.isConfirmed) {
                    form.submit();
                }

            });
        });

    });

    // HAPUS PESANAN
    document.querySelectorAll('.form-hapus-pesanan').forEach(form => {

        form.addEventListener('submit', function (event) {
            event.preventDefault();

            Swal.fire({
                title: 'Hapus Pesanan?',
                text: 'Data pesanan ini akan dihapus secara permanen.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#A65E58',
                cancelButtonColor: '#8B7968',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal'
            }).then(result => {

                if (result.isConfirmed) {
                    form.submit();
                }

            });
        });

    });

});
</script>
@endpush
