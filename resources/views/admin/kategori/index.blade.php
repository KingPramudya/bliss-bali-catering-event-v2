@extends('layouts.admin')

@section('title', 'Kategori Produk | Bliss Bali')

@section('content')
<div class="page-heading">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <span class="page-eyebrow">PENGELOLAAN PRODUK</span>
            <h1 class="page-title mt-2">Kategori Produk</h1>
            <p>Kelola kategori produk catering Bliss Bali.</p>
        </div>

        <a href="{{ route('admin.kategori.create') }}" class="btn btn-gold">
            + Tambah Kategori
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
            <h4 class="page-title mb-1">Daftar Kategori</h4>
            <small class="text-muted">
                Total {{ $kategori->total() }} kategori tersimpan
            </small>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th width="60">No.</th>
                    <th width="130">Foto</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th width="110">Status</th>
                    <th width="170">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($kategori as $index => $item)
                    <tr>
                        <td>
                            {{ $kategori->firstItem() + $index }}
                        </td>

                        <td class="text-center">
                            @if($item->foto)
                                <img
                                    src="{{ asset('storage/' . $item->foto) }}"
                                    alt="{{ $item->nama_kategori }}"
                                    style="width:85px; height:65px; object-fit:cover; border-radius:6px; display:block; margin:auto;"
                                >
                            @else
                                <span class="text-muted">Belum ada foto</span>
                            @endif
                        </td>

                        <td>
                            <strong>{{ $item->nama_kategori }}</strong>
                        </td>

                        <td style="max-width:300px;">
                            <div style="max-width:300px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                                {{ $item->deskripsi ?: '-' }}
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
                                    href="{{ route('admin.kategori.edit', $item->id) }}"
                                    class="btn btn-sm btn-warning"
                                >
                                    Edit
                                </a>

                                <form
                                    action="{{ route('admin.kategori.destroy', $item->id) }}"
                                    method="POST"
                                    class="form-hapus-kategori"
                                    data-nama="{{ $item->nama_kategori }}"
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
                        <td colspan="6" class="text-center py-5">
                            <h5>Belum Ada Kategori</h5>
                            <p class="text-muted mb-3">
                                Silakan tambahkan kategori produk terlebih dahulu.
                            </p>
                            <a href="{{ route('admin.kategori.create') }}" class="btn btn-gold">
                                Tambah Kategori
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $kategori->links() }}
    </div>

</div>
@endsection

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
