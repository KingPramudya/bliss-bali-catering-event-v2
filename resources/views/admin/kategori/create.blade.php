@extends('layouts.admin')

@section('title', 'Tambah Kategori')

@section('content')

<div class="page-heading">
    <span class="page-eyebrow">PENGELOLAAN PRODUK</span>
    <h1>Tambah Kategori</h1>
    <p>Tambahkan kategori produk baru untuk katalog Bliss Bali.</p>
</div>

<div class="page-panel">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="page-title mb-1">Formulir Kategori</h3>
            <p class="text-muted mb-0">
                Lengkapi informasi kategori di bawah ini.
            </p>
        </div>

        <a href="{{ route('admin.kategori.index') }}"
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

    <form action="{{ route('admin.kategori.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="mb-4">
            <label for="nama_kategori" class="form-label">
                Nama Kategori <span class="text-danger">*</span>
            </label>

            <input
                type="text"
                name="nama_kategori"
                id="nama_kategori"
                class="form-control"
                value="{{ old('nama_kategori') }}"
                placeholder="Contoh: Paket Pernikahan"
                maxlength="100"
                required
            >
        </div>

        <div class="mb-4">
            <label for="deskripsi" class="form-label">
                Deskripsi Kategori
            </label>

            <textarea
                name="deskripsi"
                id="deskripsi"
                class="form-control"
                rows="4"
                placeholder="Masukkan deskripsi kategori..."
            >{{ old('deskripsi') }}</textarea>
        </div>

        <div class="mb-4">
            <label for="foto" class="form-label">
                Foto Kategori
            </label>

            <input
                type="file"
                name="foto"
                id="foto"
                class="form-control"
                accept=".jpg,.jpeg,.png,.webp"
            >

            <small class="text-muted">
                Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
            </small>

            <div class="mt-3">
                <img
                    id="preview-foto"
                    src=""
                    alt="Preview foto kategori"
                    style="display:none; width:180px; height:130px; object-fit:cover; border-radius:8px; border:1px solid #C18A36;"
                >
            </div>
        </div>

        <div class="mb-4">
            <label for="status" class="form-label">
                Status Kategori <span class="text-danger">*</span>
            </label>

            <select
                name="status"
                id="status"
                class="form-select"
                required
            >
                <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>
                    Aktif
                </option>

                <option value="0" {{ old('status') === '0' ? 'selected' : '' }}>
                    Nonaktif
                </option>
            </select>
        </div>

        <hr class="my-4">

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('admin.kategori.index') }}"
               class="btn btn-outline-secondary">
                Batal
            </a>

            <button type="submit" class="btn btn-gold">
                Simpan Kategori
            </button>
        </div>

    </form>

</div>

@endsection

@push('scripts')
<script>
    document.getElementById('foto').addEventListener('change', function(event) {
        const file = event.target.files[0];
        const preview = document.getElementById('preview-foto');

        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        } else {
            preview.removeAttribute('src');
            preview.style.display = 'none';
        }
    });
</script>
@endpush
