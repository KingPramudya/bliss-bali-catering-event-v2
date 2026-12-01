@extends('layouts.admin')

@section('content')

<div class="container-fluid">

    <!-- Header Halaman -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 style="font-family: 'Playfair Display', serif;">
                Jadwal Acara
            </h2>
            <p class="text-muted mb-0">
                Kelola dan pantau jadwal kegiatan Bliss Bali.
            </p>
        </div>

        <a href="{{ route('admin.jadwal.create') }}"
           class="btn btn-gold">
            + Tambah Jadwal
        </a>
    </div>

    <!-- Notifikasi -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Tabel Jadwal -->
    <div class="card shadow-sm border-0">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Acara</th>
                            <th>Tanggal</th>
                            <th>Waktu</th>
                            <th>Lokasi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($jadwal as $index => $item)

                            <tr>
                                <td>
                                    {{ $jadwal->firstItem() + $index }}
                                </td>

                                <td>
                                    <strong>{{ $item->nama_acara }}</strong>
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($item->tanggal_acara)->translatedFormat('d F Y') }}
                                </td>

                                <td>
                                    {{ $item->waktu_acara
                                        ? \Carbon\Carbon::parse($item->waktu_acara)->format('H:i')
                                        : '-' }}
                                </td>

                                <td>
                                    {{ $item->lokasi ?? '-' }}
                                </td>

                                <td>
                                    @if($item->status === 'terjadwal')
                                        <span class="badge bg-primary">
                                            Terjadwal
                                        </span>
                                    @elseif($item->status === 'selesai')
                                        <span class="badge bg-success">
                                            Selesai
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                            Dibatalkan
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex gap-2">

                                        <a href="{{ route('admin.jadwal.edit', $item->id) }}"
                                           class="btn btn-sm btn-warning">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.jadwal.destroy', $item->id) }}"
                                              method="POST"
                                              class="form-delete">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-danger">
                                                Hapus
                                            </button>

                                        </form>

                                    </div>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div style="font-size: 35px;">▦</div>
                                    <strong>Belum Ada Jadwal Acara</strong>
                                    <p class="text-muted mb-0">
                                        Jadwal acara yang ditambahkan akan muncul di sini.
                                    </p>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-3">
                {{ $jadwal->links() }}
            </div>

        </div>
    </div>

</div>

<style>
    .btn-gold {
        background: #a47b36;
        color: white;
        border: 1px solid #a47b36;
        padding: 9px 17px;
        border-radius: 5px;
    }

    .btn-gold:hover {
        background: #82602c;
        color: white;
    }

    .table thead th {
        background: #f5e8d2;
        color: #5d4829;
        font-size: 13px;
        white-space: nowrap;
    }

    .table tbody td {
        font-size: 13px;
    }
</style>

@endsection

@push('scripts')
<script>
    document.querySelectorAll('.form-delete').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            Swal.fire({
                title: 'Hapus Jadwal?',
                text: 'Jadwal acara ini akan dihapus secara permanen.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#a47b36',
                cancelButtonColor: '#777',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>
@endpush
