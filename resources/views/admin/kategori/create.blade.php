
@extends('layouts.admin')

@section('title', 'Tambah Kategori | Bliss Bali')

@section('content')

<div class="category-form-page">

    {{-- PAGE HEADING --}}
    <div class="form-page-heading">
        <div>
            <span class="form-eyebrow">PENGELOLAAN PRODUK</span>
            <h1>Tambah Kategori</h1>
            <p>Tambahkan kategori produk baru untuk katalog Bliss Bali.</p>
        </div>

        <a href="{{ route('admin.kategori.index') }}" class="btn-back">
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>
    </div>

    {{-- FORM PANEL --}}
    <div class="category-form-panel">

        <div class="form-panel-heading">
            <div class="form-heading-icon">
                <i class="bi bi-grid"></i>
            </div>

            <div>
                <h4>Formulir Kategori</h4>
                <p>Lengkapi informasi kategori produk di bawah ini.</p>
            </div>
        </div>

        {{-- VALIDATION ERRORS --}}
        @if($errors->any())
            <div class="form-alert">
                <i class="bi bi-exclamation-circle-fill"></i>

                <div>
                    <strong>Periksa kembali data yang dimasukkan:</strong>

                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form
            action="{{ route('admin.kategori.store') }}"
            method="POST"
            enctype="multipart/form-data"
            id="formKategori"
        >
            @csrf

            <div class="form-content">

                {{-- NAMA KATEGORI --}}
                <div class="form-group-custom">
                    <label for="nama_kategori">
                        Nama Kategori
                        <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        name="nama_kategori"
                        id="nama_kategori"
                        class="custom-input"
                        value="{{ old('nama_kategori') }}"
                        placeholder="Contoh: Paket Pernikahan"
                        maxlength="100"
                        required
                    >

                    <small>
                        Masukkan nama kategori yang mudah dikenali pelanggan.
                    </small>
                </div>

                {{-- DESKRIPSI --}}
                <div class="form-group-custom">
                    <label for="deskripsi">
                        Deskripsi Kategori
                        <span class="optional">(Opsional)</span>
                    </label>

                    <textarea
                        name="deskripsi"
                        id="deskripsi"
                        class="custom-input custom-textarea"
                        rows="4"
                        placeholder="Jelaskan kategori produk ini..."
                    >{{ old('deskripsi') }}</textarea>

                    <small>
                        Berikan informasi singkat mengenai kategori produk.
                    </small>
                </div>

                {{-- FOTO --}}
                <div class="form-group-custom">
                    <label for="foto">
                        Foto Kategori
                        <span class="optional">(Opsional)</span>
                    </label>

                    <div class="upload-area" id="uploadArea">

                        <input
                            type="file"
                            name="foto"
                            id="foto"
                            accept=".jpg,.jpeg,.png,.webp"
                            hidden
                        >

                        <div class="upload-placeholder" id="uploadPlaceholder">

                            <div class="upload-icon">
                                <i class="bi bi-cloud-arrow-up"></i>
                            </div>

                            <strong>Pilih Foto Kategori</strong>

                            <span>
                                Klik area ini untuk memilih gambar dari perangkat.
                            </span>

                            <small>JPG, JPEG, PNG, atau WEBP · Maksimal 2 MB</small>

                            <button type="button" class="btn-choose-photo">
                                <i class="bi bi-image"></i>
                                Pilih Foto
                            </button>

                        </div>

                        <div class="upload-preview" id="uploadPreview">
                            <img
                                id="preview-foto"
                                src=""
                                alt="Preview foto kategori"
                            >

                            <div class="preview-information">
                                <strong id="preview-name">Nama Foto</strong>
                                <span id="preview-size">Ukuran Foto</span>

                                <button
                                    type="button"
                                    class="btn-remove-photo"
                                    id="removePhoto"
                                >
                                    <i class="bi bi-trash3"></i>
                                    Hapus Foto
                                </button>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- STATUS --}}
                <div class="form-group-custom">
                    <label for="status">
                        Status Kategori
                        <span class="required">*</span>
                    </label>

                    <select
                        name="status"
                        id="status"
                        class="custom-input custom-select"
                        required
                    >
                        <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>
                            Aktif
                        </option>

                        <option value="0" {{ old('status') === '0' ? 'selected' : '' }}>
                            Nonaktif
                        </option>
                    </select>

                    <small>
                        Kategori aktif dapat digunakan pada katalog produk.
                    </small>
                </div>

            </div>

            {{-- FORM FOOTER --}}
            <div class="form-footer">

                <a href="{{ route('admin.kategori.index') }}" class="btn-cancel">
                    Batal
                </a>

                <button type="submit" class="btn-save-category">
                    <i class="bi bi-check-lg"></i>
                    Simpan Kategori
                </button>

            </div>

        </form>

    </div>

</div>

@endsection

@push('styles')
<style>

/* =====================================
   PAGE BASE
===================================== */

.category-form-page {
    width: 100%;
    font-family: 'Poppins', sans-serif;
    color: #5D4938;
}

/* =====================================
   PAGE HEADING
===================================== */

.form-page-heading {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 25px;
}

.form-eyebrow {
    display: inline-block;
    margin-bottom: 7px;
    color: #A77C4E;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1.5px;
}

.form-page-heading h1 {
    margin: 0;
    color: #3F493F;
    font-size: 27px;
    font-weight: 700;
}

.form-page-heading p {
    margin: 7px 0 0;
    color: #8B7968;
    font-size: 12px;
}

/* =====================================
   BACK BUTTON
===================================== */

.btn-back {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 10px 15px;
    color: #806747;
    background: #F8F3EC;
    border: 1px solid #E8DCCB;
    border-radius: 7px;
    text-decoration: none;
    font-size: 11px;
    font-weight: 600;
    transition: .2s ease;
}

.btn-back:hover {
    color: #5D4938;
    background: #F0E4D4;
}

/* =====================================
   FORM PANEL
===================================== */

.category-form-panel {
    width: 100%;
    max-width: 100%;
    background: #FFFEFC;
    border: 1px solid #EEE5DA;
    border-radius: 11px;
    overflow: hidden;
    box-shadow: 0 3px 14px rgba(95, 69, 43, .035);
}

/* =====================================
   PANEL HEADING
===================================== */

.form-panel-heading {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 21px 25px;
    border-bottom: 1px solid #EEE9E1;
}

.form-heading-icon {
    width: 43px;
    height: 43px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #96744D;
    background: #F5EBDD;
    border-radius: 9px;
    font-size: 19px;
}

.form-panel-heading h4 {
    margin: 0 0 5px;
    color: #3F493F;
    font-size: 14px;
    font-weight: 700;
}

.form-panel-heading p {
    margin: 0;
    color: #968A7C;
    font-size: 10px;
}

/* =====================================
   ALERT
===================================== */

.form-alert {
    display: flex;
    align-items: flex-start;
    gap: 11px;
    margin: 22px 25px 0;
    padding: 14px 16px;
    color: #A65E58;
    background: #F7EAE6;
    border: 1px solid #EBD8D2;
    border-radius: 7px;
    font-size: 11px;
}

.form-alert > i {
    font-size: 16px;
}

.form-alert ul {
    padding-left: 17px;
}

/* =====================================
   FORM CONTENT
===================================== */

.form-content {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 23px 25px;
    padding: 26px 25px;
}

.form-group-custom {
    display: flex;
    flex-direction: column;
    min-width: 0;
}

.form-group-custom label {
    margin-bottom: 9px;
    color: #5D4938;
    font-size: 11px;
    font-weight: 600;
}

.required {
    color: #B87970;
}

.optional {
    margin-left: 4px;
    color: #A99A8B;
    font-size: 9px;
    font-weight: 400;
}

/* =====================================
   INPUTS
===================================== */

.custom-input {
    width: 100%;
    min-height: 43px;
    padding: 11px 13px;
    color: #5D4938;
    background: #FFFEFC;
    border: 1px solid #E8DED1;
    border-radius: 7px;
    outline: none;
    font-family: 'Poppins', sans-serif;
    font-size: 11px;
    transition: .2s ease;
}

.custom-input::placeholder {
    color: #B4A797;
    font-size: 10px;
}

.custom-input:focus {
    border-color: #D6AD87;
    box-shadow: 0 0 0 3px rgba(214, 173, 135, .15);
}

.custom-textarea {
    min-height: 115px;
    resize: vertical;
    line-height: 1.7;
}

.custom-select {
    cursor: pointer;
}

.form-group-custom > small {
    margin-top: 7px;
    color: #A09384;
    font-size: 9px;
    line-height: 1.6;
}

/* =====================================
   UPLOAD AREA
===================================== */

.upload-area {
    min-height: 190px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 18px;
    background: #FCF8F2;
    border: 1px dashed #D9C4A9;
    border-radius: 9px;
    transition: .2s ease;
}

.upload-area:hover {
    background: #FAF3E9;
    border-color: #C6A77E;
}

.upload-placeholder {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
}

.upload-icon {
    width: 47px;
    height: 47px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 10px;
    color: #A98558;
    background: #F3E6D3;
    border-radius: 12px;
    font-size: 23px;
}

.upload-placeholder strong {
    color: #5D4938;
    font-size: 11px;
    font-weight: 600;
}

.upload-placeholder span {
    margin-top: 5px;
    color: #968A7C;
    font-size: 9px;
}

.upload-placeholder small {
    margin-top: 7px;
    color: #A99A8B;
    font-size: 9px;
}

.btn-choose-photo {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    margin-top: 13px;
    padding: 8px 13px;
    color: #806747;
    background: #F3E2C5;
    border: 1px solid #E6D1AD;
    border-radius: 6px;
    font-family: 'Poppins', sans-serif;
    font-size: 10px;
    font-weight: 600;
    cursor: pointer;
    transition: .2s ease;
}

.btn-choose-photo:hover {
    background: #EBD7B8;
}

/* =====================================
   IMAGE PREVIEW
===================================== */

.upload-preview {
    width: 100%;
    display: none;
    align-items: center;
    gap: 17px;
}

.upload-preview img {
    width: 150px;
    height: 115px;
    object-fit: cover;
    border: 1px solid #E5D6C3;
    border-radius: 8px;
}

.preview-information {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 6px;
    min-width: 0;
}

.preview-information strong {
    max-width: 100%;
    overflow: hidden;
    color: #5D4938;
    font-size: 11px;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.preview-information span {
    color: #968A7C;
    font-size: 9px;
}

.btn-remove-photo {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-top: 5px;
    padding: 7px 10px;
    color: #A65E58;
    background: #F8EAE6;
    border: 1px solid #EBD8D2;
    border-radius: 6px;
    font-family: 'Poppins', sans-serif;
    font-size: 9px;
    cursor: pointer;
}

/* =====================================
   FORM FOOTER
===================================== */

.form-footer {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 10px;
    padding: 18px 25px;
    background: #FCFAF6;
    border-top: 1px solid #EEE9E1;
}

.btn-cancel,
.btn-save-category {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 39px;
    padding: 9px 16px;
    border-radius: 7px;
    font-family: 'Poppins', sans-serif;
    font-size: 10px;
    font-weight: 600;
    text-decoration: none;
    transition: .2s ease;
}

.btn-cancel {
    color: #806F5D;
    background: #F2EEE8;
    border: 1px solid #E6DED3;
}

.btn-cancel:hover {
    color: #5D4938;
    background: #EAE1D5;
}

.btn-save-category {
    color: #FFFFFF;
    background: #A98558;
    border: 1px solid #A98558;
    cursor: pointer;
}

.btn-save-category:hover {
    color: #FFFFFF;
    background: #94734C;
    border-color: #94734C;
}

/* =====================================
   RESPONSIVE
===================================== */

@media (max-width: 768px) {
    .form-page-heading {
        align-items: flex-start;
        flex-direction: column;
    }

    .form-page-heading h1 {
        font-size: 23px;
    }

    .form-content {
        grid-template-columns: 1fr;
        padding: 20px;
    }

    .form-panel-heading {
        padding: 18px 20px;
    }

    .form-footer {
        padding: 16px 20px;
    }
}

@media (max-width: 480px) {
    .upload-preview {
        align-items: flex-start;
        flex-direction: column;
    }

    .upload-preview img {
        width: 100%;
        height: 170px;
    }

    .form-footer {
        flex-direction: column-reverse;
    }

    .btn-cancel,
    .btn-save-category {
        width: 100%;
    }
}

</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const inputFoto = document.getElementById('foto');
    const uploadArea = document.getElementById('uploadArea');
    const placeholder = document.getElementById('uploadPlaceholder');
    const previewContainer = document.getElementById('uploadPreview');
    const previewImage = document.getElementById('preview-foto');
    const previewName = document.getElementById('preview-name');
    const previewSize = document.getElementById('preview-size');
    const removeButton = document.getElementById('removePhoto');
    const chooseButton = document.querySelector('.btn-choose-photo');

    let previewUrl = null;

    function clearPreview() {
        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
            previewUrl = null;
        }

        inputFoto.value = '';
        previewImage.removeAttribute('src');
        previewName.textContent = '';
        previewSize.textContent = '';

        previewContainer.style.display = 'none';
        placeholder.style.display = 'flex';
    }

    function showPreview(file) {

        if (!file) {
            clearPreview();
            return;
        }

        const allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (!allowedTypes.includes(file.type)) {
            alert('Format foto harus JPG, JPEG, PNG, atau WEBP.');
            clearPreview();
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran foto maksimal 2 MB.');
            clearPreview();
            return;
        }

        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
        }

        previewUrl = URL.createObjectURL(file);

        previewImage.src = previewUrl;
        previewName.textContent = file.name;
        previewSize.textContent = (file.size / 1024).toFixed(1) + ' KB';

        placeholder.style.display = 'none';
        previewContainer.style.display = 'flex';
    }

    chooseButton.addEventListener('click', function () {
        inputFoto.click();
    });

    uploadArea.addEventListener('click', function (event) {
        if (
            event.target.closest('.btn-choose-photo') ||
            event.target.closest('.btn-remove-photo')
        ) {
            return;
        }

        if (previewContainer.style.display !== 'flex') {
            inputFoto.click();
        }
    });

    inputFoto.addEventListener('change', function () {
        const file = this.files[0];
        showPreview(file);
    });

    removeButton.addEventListener('click', function () {
        clearPreview();
    });

    window.addEventListener('beforeunload', function () {
        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
        }
    });

});
</script>
@endpush
