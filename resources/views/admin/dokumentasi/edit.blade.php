
@extends('layouts.admin')

@section('title', 'Edit Dokumentasi | Bliss Bali')

@section('content')

<div class="dokumentasi-form-page">

    <div class="page-heading">
        <div>
            <span class="page-eyebrow">PENGELOLAAN KONTEN</span>
            <h1 class="page-title mt-2">Edit Dokumentasi Kegiatan</h1>
            <p>Perbarui informasi dokumentasi kegiatan Bliss Bali.</p>
        </div>
    </div>

    <div class="page-panel">

        <div class="form-header">
            <div>
                <h3>Formulir Edit Dokumentasi</h3>
                <p>Ubah informasi dokumentasi kegiatan di bawah ini.</p>
            </div>

            <a href="{{ route('admin.dokumentasi.index') }}" class="btn-kembali">
                Kembali
            </a>
        </div>

        @if($errors->any())
            <div class="alert alert-danger custom-alert">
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

            <div class="form-section">

                <div class="form-group">
                    <label for="judul" class="form-label">
                        Judul Kegiatan <span class="required">*</span>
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

                    @error('judul')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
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

                    @error('deskripsi')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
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

                    @error('tanggal_kegiatan')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Foto Saat Ini</label>

                    @if($dokumentasi->foto)
                        <div class="current-photo-container">
                            <img
                                src="{{ asset('storage/' . $dokumentasi->foto) }}"
                                alt="{{ $dokumentasi->judul }}"
                                class="preview-image"
                            >
                            <small class="field-hint">
                                Foto yang sedang digunakan pada dokumentasi ini.
                            </small>
                        </div>
                    @else
                        <div class="no-current-photo">
                            Belum ada foto dokumentasi.
                        </div>
                    @endif
                </div>

                <div class="form-group">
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

                    <small class="field-hint">
                        Kosongkan jika tidak ingin mengganti foto.
                        Format JPG, JPEG, PNG, atau WebP. Ukuran maksimal 2 MB.
                    </small>

                    <div class="preview-container" id="preview-container" style="display: none;">
                        <p class="preview-label">Preview Foto Baru</p>

                        <img
                            id="preview-foto"
                            src=""
                            alt="Preview foto baru"
                            class="preview-image"
                        >
                    </div>

                    @error('foto')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="status" class="form-label">
                        Status Dokumentasi <span class="required">*</span>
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

                    @error('status')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

            </div>

            <div class="form-footer">
                <a href="{{ route('admin.dokumentasi.index') }}" class="btn-batal">
                    Batal
                </a>

                <button type="submit" class="btn-simpan">
                    Simpan Perubahan
                </button>
            </div>

        </form>

    </div>

</div>

@endsection

@push('styles')
<style>
    .dokumentasi-form-page {
        font-family: 'Poppins', sans-serif;
        color: #59452B;
    }

    .dokumentasi-form-page .page-heading {
        background: #FDF5E8;
    }

    .dokumentasi-form-page .page-title,
    .dokumentasi-form-page h1,
    .dokumentasi-form-page h2,
    .dokumentasi-form-page h3,
    .dokumentasi-form-page h4,
    .dokumentasi-form-page p,
    .dokumentasi-form-page label,
    .dokumentasi-form-page input,
    .dokumentasi-form-page textarea,
    .dokumentasi-form-page select,
    .dokumentasi-form-page button,
    .dokumentasi-form-page a,
    .dokumentasi-form-page small {
        font-family: 'Poppins', sans-serif;
    }

    .dokumentasi-form-page .page-eyebrow {
        color: #AD8039;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 1.5px;
    }

    .dokumentasi-form-page .page-heading p {
        color: #927D65;
        font-size: 13px;
        margin-top: 5px;
    }

    .dokumentasi-form-page .page-panel {
        padding: 26px;
        background: #FFFDFA;
        border: 1px solid #E9D9C4;
        border-radius: 13px;
        box-shadow: 0 3px 12px rgba(100, 72, 39, 0.04);
    }

    .dokumentasi-form-page .form-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 27px;
    }

    .dokumentasi-form-page .form-header h3 {
        color: #59452B;
        font-size: 17px;
        font-weight: 600;
        margin-bottom: 6px;
    }

    .dokumentasi-form-page .form-header p {
        color: #9A8872;
        font-size: 11px;
        margin-bottom: 0;
    }

    .dokumentasi-form-page .btn-kembali {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 8px 17px;
        border: 1px solid #D8C5AC;
        border-radius: 7px;
        background: #fffdf9;
        color: #806B52;
        font-size: 11px;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .dokumentasi-form-page .btn-kembali:hover {
        background: #F5E8D6;
        color: #59452B;
    }

    .dokumentasi-form-page .custom-alert {
        border: none;
        border-radius: 8px;
        font-size: 11px;
        margin-bottom: 24px;
    }

    .dokumentasi-form-page .custom-alert ul {
        padding-left: 20px;
    }

    .dokumentasi-form-page .form-section {
        max-width: 850px;
    }

    .dokumentasi-form-page .form-group {
        margin-bottom: 23px;
    }

    .dokumentasi-form-page .form-label {
        display: block;
        margin-bottom: 9px;
        color: #685239;
        font-size: 12px;
        font-weight: 600;
    }

    .dokumentasi-form-page .required {
        color: #B65D4D;
    }

    .dokumentasi-form-page .form-control,
    .dokumentasi-form-page .form-select {
        min-height: 43px;
        padding: 10px 13px;
        border: 1px solid #E3D3BF;
        border-radius: 7px;
        background-color: #FFFEFC;
        color: #59452B;
        font-size: 11px;
        box-shadow: none;
    }

    .dokumentasi-form-page textarea.form-control {
        min-height: 125px;
        resize: vertical;
    }

    .dokumentasi-form-page .form-control:focus,
    .dokumentasi-form-page .form-select:focus {
        border-color: #C49A60;
        box-shadow: 0 0 0 3px rgba(196, 154, 96, 0.12);
    }

    .dokumentasi-form-page .form-control::placeholder {
        color: #B5A58F;
    }

    .dokumentasi-form-page input[type="file"].form-control {
        padding: 8px 10px;
    }

    .dokumentasi-form-page .field-hint {
        display: block;
        margin-top: 8px;
        color: #9A8872;
        font-size: 10px;
    }

    .dokumentasi-form-page .field-error {
        display: block;
        margin-top: 6px;
        color: #B65D4D;
        font-size: 10px;
    }

    .dokumentasi-form-page .current-photo-container {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 2px;
    }

    .dokumentasi-form-page .preview-container {
        margin-top: 18px;
    }

    .dokumentasi-form-page .preview-label {
        color: #685239;
        font-size: 11px;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .dokumentasi-form-page .preview-image {
        width: 220px;
        height: 160px;
        object-fit: cover;
        border: 1px solid #D8C5AC;
        border-radius: 9px;
        background: #F5E8D6;
    }

    .dokumentasi-form-page .no-current-photo {
        display: inline-block;
        padding: 12px 15px;
        border: 1px dashed #D8C5AC;
        border-radius: 7px;
        background: #FAF3E9;
        color: #9A8872;
        font-size: 11px;
    }

    .dokumentasi-form-page .form-footer {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 9px;
        padding-top: 22px;
        margin-top: 28px;
        border-top: 1px solid #EFE4D5;
    }

    .dokumentasi-form-page .btn-batal,
    .dokumentasi-form-page .btn-simpan {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 39px;
        padding: 9px 18px;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .dokumentasi-form-page .btn-batal {
        border: 1px solid #D8C5AC;
        background: #fffdf9;
        color: #806B52;
    }

    .dokumentasi-form-page .btn-batal:hover {
        background: #F5E8D6;
        color: #59452B;
    }

    .dokumentasi-form-page .btn-simpan {
        border: 1px solid #C49A60;
        background: #D6AD87;
        color: #59452B;
        cursor: pointer;
    }

    .dokumentasi-form-page .btn-simpan:hover {
        background: #C99B6F;
        color: #fff;
    }

    @media (max-width: 768px) {
        .dokumentasi-form-page .page-panel {
            padding: 17px;
        }

        .dokumentasi-form-page .form-header {
            align-items: flex-start;
        }

        .dokumentasi-form-page .form-footer {
            flex-wrap: wrap;
        }

        .dokumentasi-form-page .btn-batal,
        .dokumentasi-form-page .btn-simpan {
            flex: 1;
        }
    }
</style>
@endpush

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
            previewFoto.src = '';
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran foto maksimal 2 MB.');
            this.value = '';
            previewContainer.style.display = 'none';
            previewFoto.src = '';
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
