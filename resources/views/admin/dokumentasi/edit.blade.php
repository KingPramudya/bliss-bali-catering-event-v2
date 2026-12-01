@extends('layouts.admin')

@section('title', 'Edit Dokumentasi | Bliss Bali')

@section('content')

<div class="page-heading">
    <div>
        <span class="page-eyebrow">PENGELOLAAN KONTEN</span>
        <h1 class="page-title mt-2">Edit Dokumentasi Kegiatan</h1>
        <p>Perbarui informasi dokumentasi kegiatan Bliss Bali.</p>
    </div>
</div>

<div class="page-panel">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h3 class="page-title mb-1">Formulir Edit Dokumentasi</h3>
            <p class="text-muted mb-0">
                Ubah informasi dokumentasi kegiatan di bawah ini.
            </p>
        </div>

        <a href="{{ route('admin.dokumentasi.index') }}"
           class="btn btn-outline-secondary">
            Kembali
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        action="{{ route('admin.dokumentasi.update', $dokumentasi->id) }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf
        @method('PUT')

        <!-- Judul Kegiatan -->
        <div class="mb-4">
            <label for="judul" class="form-label">
                Judul Kegiatan <span class="text-danger">*</span>
            </label>

            <input
                type="text"
                name="judul"
                id="judul"
                class="form-control"
                value="{{ old('judul', $dokumentasi->judul) }}"
                maxlength="150"
                required
            >
        </div>

        <!-- Deskripsi -->
        <div class="mb-4">
            <label for="deskripsi" class="form-label">
                Deskripsi Kegiatan
            </label>

            <textarea
                name="deskripsi"
                id="deskripsi"
                class="form-control"
                rows="5"
                placeholder="Ceritakan kegiatan yang didokumentasikan..."
            >{{ old('deskripsi', $dokumentasi->deskripsi) }}</textarea>
        </div>

        <!-- Tanggal Kegiatan -->
        <div class="mb-4">
            <label for="tanggal_kegiatan" class="form-label">
                Tanggal Kegiatan
            </label>

            <input
                type="date"
                name="tanggal_kegiatan"
                id="tanggal_kegiatan"
                class="form-control"
                value="{{ old(
                    'tanggal_kegiatan',
                    $dokumentasi->tanggal_kegiatan
                        ? $dokumentasi->tanggal_kegiatan->format('Y-m-d')
                        : ''
                ) }}"
            >
        </div>

        <!-- Foto Lama -->
        <div class="mb-4">
            <label class="form-label">Foto Saat Ini</label>

            @if($dokumentasi->foto)
                <div class="mb-3">
                    <img
                        src="{{ asset('storage/' . $dokumentasi->foto) }}"
                        alt="{{ $dokumentasi->judul }}"
                        style="width: 220px; height: 160px; object-fit: cover; border-radius: 10px; border: 1px solid #AD8039;"
                    >
                </div>
            @else
                <p class="text-muted">Belum ada foto.</p>
            @endif
        </div>

        <!-- Foto Baru -->
        <div class="mb-4">
            <label for="foto" class="form-label">
                Ganti Foto Dokumentasi
            </label>

            <input
                type="file"
                name="foto"
                id="foto"
                class="form-control"
                accept="image/jpeg,image/png,image/webp"
            >

            <small class="text-muted">
                Kosongkan jika tidak ingin mengganti foto.
                Format JPG, JPEG, PNG, atau WebP. Maksimal 2 MB.
            </small>

            <!-- Preview Foto Baru -->
            <div class="mt-3" id="preview-container" style="display: none;">
                <p class="fw-semibold mb-2">Preview Foto Baru:</p>

                <img
                    id="preview-foto"
                    src=""
                    alt="Preview foto baru"
                    style="width: 220px; height: 160px; object-fit: cover; border-radius: 10px; border: 1px solid #AD8039;"
                >
            </div>
        </div>

        <!-- Status -->
        <div class="mb-4">
            <label for="status" class="form-label">
                Status Dokumentasi <span class="text-danger">*</span>
            </label>

            <select name="status" id="status" class="form-select" required>
                <option value="1"
                    {{ old('status', (string) $dokumentasi->status) === '1' ? 'selected' : '' }}>
                    Aktif
                </option>

                <option value="0"
                    {{ old('status', (string) $dokumentasi->status) === '0' ? 'selected' : '' }}>
                    Nonaktif
                </option>
            </select>
        </div>

        <hr class="my-4">

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('admin.dokumentasi.index') }}"
               class="btn btn-outline-secondary">
                Batal
            </a>

            <button type="submit" class="btn btn-gold">
                Simpan Perubahan
            </button>
        </div>

    </form>

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const inputFoto = document.getElementById('foto');
    const previewContainer = document.getElementById('preview-container');
    const previewFoto = document.getElementById('preview-foto');

    inputFoto.addEventListener('change', function () {

        const file = this.files[0];

        if (!file) {
            previewContainer.style.display = 'none';
            previewFoto.src = '';
            return;
        }

        const formatDiizinkan = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (!formatDiizinkan.includes(file.type)) {
            alert('Format foto harus JPG, JPEG, PNG, atau WebP.');
            this.value = '';
            previewContainer.style.display = 'none';
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran foto maksimal 2 MB.');
            this.value = '';
            previewContainer.style.display = 'none';
            return;
        }

        const reader = new FileReader();

        reader.onload = function (event) {
            previewFoto.src = event.target.result;
            previewContainer.style.display = 'block';
        };

        reader.readAsDataURL(file);
    });

});
</script>
@endpush
