
@extends('layouts.admin')

@section('title', 'Edit Kategori')

@section('content')

<div class="category-edit-page">

    <div class="page-heading">
        <span class="page-eyebrow">PENGELOLAAN PRODUK</span>
        <h1>Edit Kategori</h1>
        <p>Perbarui informasi kategori produk katalog Bliss Bali.</p>
    </div>

    <div class="page-panel category-form-panel">

        <div class="form-header">
            <div class="form-header-icon">
                <i class="bi bi-pencil-square"></i>
            </div>

            <div>
                <h3 class="page-title mb-1">Formulir Edit Kategori</h3>
                <p class="form-subtitle mb-0">
                    Perbarui informasi kategori di bawah ini.
                </p>
            </div>

            <a href="{{ route('admin.kategori.index') }}" class="btn-back">
                <i class="bi bi-arrow-left"></i>
                Kembali
            </a>
        </div>

        @if($errors->any())
            <div class="alert alert-danger custom-alert">
                <strong>
                    <i class="bi bi-exclamation-circle me-2"></i>
                    Periksa kembali data yang dimasukkan:
                </strong>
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

            <div class="category-form-grid">

                <!-- NAMA KATEGORI -->
                <div class="form-group-custom">
                    <label for="nama_kategori" class="form-label-custom">
                        Nama Kategori <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        name="nama_kategori"
                        id="nama_kategori"
                        class="form-control-custom @error('nama_kategori') is-invalid @enderror"
                        value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
                        placeholder="Contoh: Paket Pernikahan"
                        maxlength="100"
                        required
                    >

                    @error('nama_kategori')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <!-- STATUS -->
                <div class="form-group-custom">
                    <label for="status" class="form-label-custom">
                        Status Kategori <span class="required">*</span>
                    </label>

                    <select
                        name="status"
                        id="status"
                        class="form-select-custom @error('status') is-invalid @enderror"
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

                    @error('status')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <!-- DESKRIPSI -->
                <div class="form-group-custom full-width">
                    <label for="deskripsi" class="form-label-custom">
                        Deskripsi Kategori
                    </label>

                    <textarea
                        name="deskripsi"
                        id="deskripsi"
                        class="form-control-custom"
                        rows="4"
                        placeholder="Masukkan deskripsi kategori..."
                    >{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
                </div>

                <!-- FOTO -->
                <div class="form-group-custom full-width">
                    <label for="foto" class="form-label-custom">
                        Foto Kategori
                    </label>

                    <div class="upload-container">
                        <div class="upload-icon">
                            <i class="bi bi-cloud-arrow-up"></i>
                        </div>

                        <div class="upload-text">
                            <strong>Ganti foto kategori</strong>
                            <span>Pilih foto baru jika ingin mengganti foto saat ini.</span>
                        </div>

                        <input
                            type="file"
                            name="foto"
                            id="foto"
                            accept=".jpg,.jpeg,.png,.webp"
                            class="upload-input"
                        >

                        <label for="foto" class="upload-button">
                            <i class="bi bi-image me-2"></i>Pilih Foto
                        </label>
                    </div>

                    <small class="upload-info">
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                        Kosongkan jika tidak ingin mengganti foto.
                    </small>

                    <div class="preview-wrapper">
                        <p class="preview-title">Preview Foto</p>

                        @if($kategori->foto)
                            <img
                                id="preview-foto"
                                src="{{ asset('storage/' . $kategori->foto) }}"
                                alt="Foto kategori saat ini"
                                class="preview-image"
                            >
                        @else
                            <img
                                id="preview-foto"
                                src=""
                                alt="Preview foto kategori"
                                class="preview-image"
                                style="display: none;"
                            >

                            <div id="tanpa-foto" class="empty-preview">
                                <i class="bi bi-image"></i>
                                <span>Belum ada foto kategori.</span>
                            </div>
                        @endif
                    </div>

                    <button
                        type="button"
                        id="hapus-preview"
                        class="remove-preview"
                        style="display: none;"
                    >
                        <i class="bi bi-x-circle"></i>
                        Batalkan foto baru
                    </button>

                    @error('foto')
                        <small class="text-danger d-block mt-2">{{ $message }}</small>
                    @enderror
                </div>

            </div>

            <div class="form-footer">
                <a href="{{ route('admin.kategori.index') }}" class="btn-cancel">
                    Batal
                </a>

                <button type="submit" class="btn-save">
                    <i class="bi bi-check-circle me-2"></i>
                    Simpan Perubahan
                </button>
            </div>

        </form>

    </div>

</div>

@endsection

@push('styles')
<style>
    /* FONT POPPINS */
    .category-edit-page {
        font-family: 'Poppins', sans-serif;
        color: #59452B;
    }

    .category-edit-page * {
        font-family: 'Poppins', sans-serif;
    }

    /* HEADER HALAMAN */
    .category-edit-page .page-heading {
        font-family: 'Poppins', sans-serif;
    }

    .category-edit-page .page-heading h1 {
        font-family: 'Poppins', sans-serif;
        font-size: 30px;
        font-weight: 700;
        color: #354B3F;
    }

    .category-edit-page .page-heading p {
        font-family: 'Poppins', sans-serif;
        font-size: 13px;
        color: #8B887D;
    }

    .category-edit-page .page-eyebrow {
        font-family: 'Poppins', sans-serif;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: .5px;
        color: #8B887D;
    }

    /* PANEL */
    .category-form-panel {
        background: linear-gradient(135deg, #FFF9F0, #F5E6D0);
        border: 1px solid #D2B48C;
        border-radius: 14px;
        padding: 30px;
        box-shadow: 0 5px 18px rgba(93, 73, 56, 0.06);
    }

    .form-header {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 28px;
        padding-bottom: 22px;
        border-bottom: 1px solid #E5D2B7;
    }

    .form-header-icon {
        width: 52px;
        height: 52px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #EAD0AE;
        color: #76583D;
        border-radius: 12px;
        font-size: 23px;
    }

    .form-header .page-title {
        font-family: 'Poppins', sans-serif;
        color: #5D4938;
        font-size: 19px;
        font-weight: 600;
    }

    .form-subtitle {
        color: #8B7968;
        font-size: 12px;
    }

    .btn-back {
        margin-left: auto;
        text-decoration: none;
        color: #70583F;
        border: 1px solid #D2B48C;
        padding: 9px 17px;
        border-radius: 7px;
        font-size: 12px;
        transition: .2s;
        white-space: nowrap;
    }

    .btn-back:hover {
        background: #EEDBC1;
        color: #59452B;
    }

    .custom-alert {
        border-radius: 9px;
        font-size: 12px;
    }

    /* FORM */
    .category-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 24px;
    }

    .form-group-custom {
        min-width: 0;
    }

    .form-group-custom.full-width {
        grid-column: 1 / -1;
    }

    .form-label-custom {
        display: block;
        margin-bottom: 9px;
        color: #604B38;
        font-size: 13px;
        font-weight: 600;
    }

    .required {
        color: #C45E45;
    }

    .form-control-custom,
    .form-select-custom {
        width: 100%;
        min-height: 45px;
        padding: 11px 14px;
        border: 1px solid #D8BD99;
        border-radius: 7px;
        background: #FFFCF7;
        color: #59452B;
        font-family: 'Poppins', sans-serif;
        font-size: 13px;
        outline: none;
        transition: .2s;
    }

    .form-control-custom:focus,
    .form-select-custom:focus {
        border-color: #BD966B;
        box-shadow: 0 0 0 3px rgba(189, 150, 107, .13);
    }

    textarea.form-control-custom {
        min-height: 115px;
        resize: vertical;
    }

    /* UPLOAD FOTO */
    .upload-container {
        display: flex;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        padding: 20px;
        border: 1px dashed #C9A77E;
        border-radius: 10px;
        background: #FFF9F0;
    }

    .upload-icon {
        width: 45px;
        height: 45px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: #F1DFC6;
        color: #896743;
        font-size: 23px;
    }

    .upload-text {
        display: flex;
        flex-direction: column;
        flex: 1;
        gap: 4px;
        color: #624D38;
        font-size: 13px;
    }

    .upload-text span {
        color: #99836D;
        font-size: 11px;
    }

    .upload-input {
        display: none;
    }

    .upload-button {
        padding: 9px 17px;
        background: #D6AD87;
        color: #59452B;
        border-radius: 7px;
        cursor: pointer;
        font-size: 12px;
        font-weight: 600;
        transition: .2s;
    }

    .upload-button:hover {
        background: #C99B70;
    }

    .upload-info {
        display: block;
        margin-top: 10px;
        color: #917D68;
        font-size: 11px;
    }

    /* PREVIEW */
    .preview-wrapper {
        margin-top: 20px;
    }

    .preview-title {
        margin-bottom: 10px;
        color: #604B38;
        font-size: 12px;
        font-weight: 600;
    }

    .preview-image {
        display: block;
        width: 180px;
        height: 130px;
        object-fit: cover;
        border: 1px solid #D2B48C;
        border-radius: 9px;
        background: #F7EAD8;
    }

    .empty-preview {
        width: 180px;
        height: 130px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border: 1px dashed #D2B48C;
        border-radius: 9px;
        background: #FFF9F0;
        color: #A18B74;
        font-size: 11px;
    }

    .empty-preview i {
        font-size: 27px;
    }

    .remove-preview {
        display: block;
        margin-top: 10px;
        padding: 6px 11px;
        border: 1px solid #D8B7A8;
        border-radius: 6px;
        background: #FFF5F0;
        color: #A65E4D;
        font-size: 11px;
        cursor: pointer;
    }

    .remove-preview:hover {
        background: #F8E4DB;
    }

    /* FOOTER FORM */
    .form-footer {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 30px;
        padding-top: 22px;
        border-top: 1px solid #E5D2B7;
    }

    .btn-cancel,
    .btn-save {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 10px 20px;
        border-radius: 7px;
        font-family: 'Poppins', sans-serif;
        font-size: 12px;
        text-decoration: none;
        transition: .2s;
        cursor: pointer;
    }

    .btn-cancel {
        border: 1px solid #CDB99F;
        background: #FFFDF9;
        color: #78634E;
    }

    .btn-cancel:hover {
        background: #F0E4D3;
        color: #59452B;
    }

    .btn-save {
        border: 1px solid #B98D5E;
        background: #D6AD87;
        color: #59452B;
        font-weight: 600;
    }

    .btn-save:hover {
        background: #C99B70;
        color: #493722;
    }

    @media (max-width: 768px) {
        .category-form-panel {
            padding: 20px;
        }

        .category-form-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .form-group-custom.full-width {
            grid-column: auto;
        }

        .form-header {
            flex-wrap: wrap;
        }

        .btn-back {
            margin-left: 0;
        }
    }

    @media (max-width: 480px) {
        .upload-container {
            align-items: flex-start;
        }

        .upload-button {
            width: 100%;
            text-align: center;
        }

        .form-footer {
            flex-direction: column-reverse;
        }

        .btn-cancel,
        .btn-save {
            width: 100%;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const inputFoto = document.getElementById('foto');
        const preview = document.getElementById('preview-foto');
        const tanpaFoto = document.getElementById('tanpa-foto');
        const hapusPreview = document.getElementById('hapus-preview');

        let objectUrl = null;

        if (!inputFoto || !preview) {
            return;
        }

        inputFoto.addEventListener('change', function (event) {
            const file = event.target.files[0];

            if (!file) {
                return;
            }

            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            if (!allowedTypes.includes(file.type)) {
                alert('Format foto harus JPG, JPEG, PNG, atau WEBP.');
                inputFoto.value = '';
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran foto maksimal 2 MB.');
                inputFoto.value = '';
                return;
            }

            if (objectUrl) {
                URL.revokeObjectURL(objectUrl);
            }

            objectUrl = URL.createObjectURL(file);

            preview.src = objectUrl;
            preview.style.display = 'block';

            if (tanpaFoto) {
                tanpaFoto.style.display = 'none';
            }

            if (hapusPreview) {
                hapusPreview.style.display = 'inline-flex';
            }
        });

        if (hapusPreview) {
            hapusPreview.addEventListener('click', function () {
                inputFoto.value = '';

                if (objectUrl) {
                    URL.revokeObjectURL(objectUrl);
                    objectUrl = null;
                }

                @if($kategori->foto)
                    preview.src = @json(asset('storage/' . $kategori->foto));
                    preview.style.display = 'block';
                @else
                    preview.src = '';
                    preview.style.display = 'none';

                    if (tanpaFoto) {
                        tanpaFoto.style.display = 'flex';
                    }
                @endif

                hapusPreview.style.display = 'none';
            });
        }
    });
</script>
@endpush
