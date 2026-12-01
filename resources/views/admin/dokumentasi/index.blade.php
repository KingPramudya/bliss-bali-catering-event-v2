@extends('layouts.admin')

@section('title', 'Dokumentasi Kegiatan | Bliss Bali')

@section('content')

<div class="page-heading">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <span class="page-eyebrow">PENGELOLAAN KONTEN</span>
            <h1 class="page-title mt-2">Dokumentasi Kegiatan</h1>
            <p>Kelola dokumentasi kegiatan Bliss Bali.</p>
        </div>

        <a href="{{ route('admin.dokumentasi.create') }}" class="btn btn-gold">
            + Tambah Dokumentasi
        </a>
    </div>
</div>

<div class="page-panel">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h4 class="page-title mb-1">Daftar Dokumentasi</h4>
            <small class="text-muted">
                Total {{ $dokumentasi->total() }} dokumentasi tersimpan
            </small>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">

            <thead>
                <tr>
                    <th width="60">No.</th>
                    <th width="130">Foto</th>
                    <th>Judul Kegiatan</th>
                    <th>Deskripsi</th>
                    <th width="150">Tanggal Kegiatan</th>
                    <th width="110">Status</th>
                    <th width="170">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($dokumentasi as $index => $item)
                    <tr>
                        <td>
                            {{ $dokumentasi->firstItem() + $index }}
                        </td>

                        <!-- Foto -->
                        <td>
                            @if($item->foto)
                                <img
                                    src="{{ asset('storage/' . $item->foto) }}"
                                    alt="{{ $item->judul }}"
                                    style="width: 100px; height: 75px; object-fit: cover; border-radius: 8px;"
                                >
                            @else
                                <span class="text-muted">Tidak ada foto</span>
                            @endif
                        </td>

                        <!-- Judul -->
                        <td>
                            <strong>{{ $item->judul }}</strong>
                        </td>

                        <!-- Deskripsi -->
                        <td style="max-width: 250px;">
                            <div style="max-width: 250px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                {{ $item->deskripsi ?: '-' }}
                            </div>
                        </td>

                        <!-- Tanggal -->
                        <td>
                            {{ $item->tanggal_kegiatan
                                ? $item->tanggal_kegiatan->format('d/m/Y')
                                : '-' }}
                        </td>

                        <!-- Status -->
                        <td>
                            @if($item->status)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Nonaktif</span>
                            @endif
                        </td>

                        <!-- Aksi -->
                        <td>
                            <div class="d-flex gap-2">
                                <a
                                    href="{{ route('admin.dokumentasi.edit', $item->id) }}"
                                    class="btn btn-sm btn-warning"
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

                                    <button type="submit" class="btn btn-sm btn-danger">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <h5>Belum Ada Dokumentasi Kegiatan</h5>

                            <p class="text-muted mb-3">
                                Silakan tambahkan dokumentasi kegiatan terlebih dahulu.
                            </p>

                            <a
                                href="{{ route('admin.dokumentasi.create') }}"
                                class="btn btn-gold"
                            >
                                Tambah Dokumentasi
                            </a>
                        </td>
                    </tr>
                @endforelse

            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $dokumentasi->links() }}
    </div>

</div>

@endsection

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
