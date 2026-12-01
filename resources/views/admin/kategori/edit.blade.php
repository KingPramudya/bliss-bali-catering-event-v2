@extends('layouts.admin')

@section('title', 'Edit Kategori')

@section('content')

<div class="page-heading">
    <span class="page-eyebrow">PENGELOLAAN PRODUK</span>
    <h1>Edit Kategori</h1>
    <p>Perbarui informasi kategori produk katalog Bliss Bali.</p>
</div>

<div class="page-panel">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="page-title mb-1">Formulir Edit Kategori</h3>
            <p class="text-muted mb-0">
                Perbarui informasi kategori di bawah ini.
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

    <form action="{{ route('admin.kategori.update', $kategori->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="nama_kategori" class="form-label">
                Nama Kategori <span class="text-danger">*</span>
            </label>

            <input
                type="text"
                name="nama_kategori"
                id="nama_kategori"
                class="form-control"
                value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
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
            >{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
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
                Kosongkan jika tidak ingin mengganti foto.
            </small>

            <div class="mt-3">
                <p class="mb-2">Foto Saat Ini:</p>

                @if($kategori->foto)
                    <img
                        id="preview-foto"
                        src="{{ asset('storage/' . $kategori->foto) }}"
                        alt="Foto kategori saat ini"
                        style="width:180px; height:130px; object-fit:cover; border-radius:8px; border:1px solid #C18A36;"
                    >
                @else
                    <img
                        id="preview-foto"
                        src=""
                        alt="Preview foto kategori"
                        style="display:none; width:180px; height:130px; object-fit:cover; border-radius:8px; border:1px solid #C18A36;"
                    >

                    <p id="tanpa-foto" class="text-muted">
                        Belum ada foto kategori.
                    </p>
                @endif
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
                <option value="1"
                    {{ old('status', (string) $kategori->status) == '1' ? 'selected' : '' }}>
                    Aktif
                </option>

                <option value="0"
                    {{ old('status', (string) $kategori->status) == '0' ? 'selected' : '' }}>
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
                Simpan Perubahan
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
        const tanpaFoto = document.getElementById('tanpa-foto');

        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';

            if (tanpaFoto) {
                tanpaFoto.style.display = 'none';
            }
        }
    });
</script>
@endpush
