@extends('layouts.admin')

@section('title', 'Paket Catering | Bliss Bali')

@section('content')

<div class="page-heading">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <span class="page-eyebrow">PENGELOLAAN PRODUK</span>
            <h1 class="page-title mt-2">Paket Catering</h1>
            <p>Kelola daftar paket catering Bliss Bali.</p>
        </div>

        <a href="{{ route('admin.paket.create') }}" class="btn btn-gold">
            + Tambah Paket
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
            <h4 class="page-title mb-1">Daftar Paket Catering</h4>
            <small class="text-muted">
                Total {{ $paket->total() }} paket tersimpan
            </small>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead>
                <tr>
                    <th width="60">No.</th>
                    <th>Nama Paket</th>
                    <th>Kategori</th>
                    <th>Deskripsi Singkat</th>
                    <th>Isi Menu</th>
                    <th width="110">Status</th>
                    <th width="170">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($paket as $index => $item)
                    <tr>
                        <td>
                            {{ $paket->firstItem() + $index }}
                        </td>

                        <td>
                            <strong>{{ $item->nama_paket }}</strong>
                        </td>

                        <td>
                            {{ $item->kategori->nama_kategori ?? '-' }}
                        </td>

                        <td style="max-width:250px;">
                            <div style="max-width:250px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                                {{ $item->deskripsi_singkat ?: '-' }}
                            </div>
                        </td>

                        <!-- Isi Menu -->
                        <td style="min-width:200px;">
                            @forelse($item->itemMenu as $menu)
                                <span class="badge bg-light text-dark border mb-1">
                                    {{ $menu->nama_menu }}
                                </span>
                            @empty
                                <span class="text-muted">Belum ada menu</span>
                            @endforelse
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
                                    href="{{ route('admin.paket.edit', $item->id) }}"
                                    class="btn btn-sm btn-warning"
                                >
                                    Edit
                                </a>

                                <form
                                    action="{{ route('admin.paket.destroy', $item->id) }}"
                                    method="POST"
                                    class="form-hapus-paket"
                                    data-nama="{{ $item->nama_paket }}"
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
                            <h5>Belum Ada Paket Catering</h5>

                            <p class="text-muted mb-3">
                                Silakan tambahkan paket catering terlebih dahulu.
                            </p>

                            <a href="{{ route('admin.paket.create') }}" class="btn btn-gold">
                                Tambah Paket
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $paket->links() }}
    </div>

</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
