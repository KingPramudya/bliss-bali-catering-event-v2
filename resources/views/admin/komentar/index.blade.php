@extends('layouts.admin')

@section('title', 'Komentar Pelanggan | Bliss Bali')

@section('content')

<div class="page-heading">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <span class="page-eyebrow">PENGELOLAAN KONTEN</span>
            <h1 class="page-title mt-2">Komentar Pelanggan</h1>
            <p>Kelola komentar dan ulasan pelanggan Bliss Bali.</p>
        </div>

        <a href="{{ route('admin.komentar.create') }}" class="btn btn-gold">
            + Tambah Komentar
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

    <div class="mb-4">
        <h4 class="page-title mb-1">Daftar Komentar Pelanggan</h4>
        <small class="text-muted">
            Total {{ $komentar->total() }} komentar tersimpan
        </small>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead>
                <tr>
                    <th width="60">No.</th>
                    <th>Nama Pelanggan</th>
                    <th>Isi Komentar</th>
                    <th width="110">Status</th>
                    <th width="170">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($komentar as $index => $item)
                    <tr>
                        <td>
                            {{ $komentar->firstItem() + $index }}
                        </td>

                        <td>
                            <strong>{{ $item->nama_pelanggan }}</strong>
                        </td>

                        <td style="max-width: 400px;">
                            <div style="max-width: 400px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                {{ $item->isi_komentar }}
                            </div>
                        </td>

                        <td>
                            @if($item->status)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Nonaktif</span>
                            @endif
                        </td>

                        <td>
                            <div class="d-flex gap-2">
                                <a
                                    href="{{ route('admin.komentar.edit', $item->id) }}"
                                    class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <form
                                    action="{{ route('admin.komentar.destroy', $item->id) }}"
                                    method="POST"
                                    class="form-hapus-komentar"
                                    data-nama="{{ $item->nama_pelanggan }}">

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
                        <td colspan="5" class="text-center py-5">
                            <h5>Belum Ada Komentar Pelanggan</h5>

                            <p class="text-muted mb-3">
                                Silakan tambahkan komentar pelanggan terlebih dahulu.
                            </p>

                            <a href="{{ route('admin.komentar.create') }}" class="btn btn-gold">
                                Tambah Komentar
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $komentar->links() }}
    </div>

</div>

@endsection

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
                focusCancel: true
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
