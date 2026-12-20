@extends('layouts.admin')

@section('title', 'Edit Isi Menu | Bliss Bali')

@section('content')

<div class="isi-menu-form-page">

    <!-- HEADER -->
    <div class="page-heading">
        <span class="page-eyebrow">PENGELOLAAN PRODUK</span>
        <h1>Edit Isi Menu</h1>
        <p>Perbarui informasi item menu Bliss Bali.</p>
    </div>

    <!-- PANEL FORM -->
    <div class="menu-form-panel">

        <div class="form-header">
            <div class="form-header-icon">
                <i class="bi bi-pencil-square"></i>
            </div>

            <div>
                <h3>Formulir Edit Menu</h3>
                <p>Ubah informasi menu sesuai kebutuhan.</p>
            </div>

            <a href="{{ route('admin.menu.index') }}" class="btn-back">
                <i class="bi bi-arrow-left"></i>
                Kembali
            </a>
        </div>

        <!-- VALIDASI -->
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

        <form
            action="{{ route('admin.menu.update', $menu->id) }}"
            method="POST"
        >
            @csrf
            @method('PUT')

            <div class="form-grid">

                <!-- NAMA MENU -->
                <div class="form-group-custom full-width">
                    <label for="nama_menu" class="form-label-custom">
                        Nama Menu <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        name="nama_menu"
                        id="nama_menu"
                        class="form-control-custom"
                        value="{{ old('nama_menu', $menu->nama_menu) }}"
                        maxlength="150"
                        placeholder="Contoh: Ayam Betutu"
                        required
                    >

                    @error('nama_menu')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <!-- DESKRIPSI -->
                <div class="form-group-custom full-width">
                    <label for="deskripsi" class="form-label-custom">
                        Deskripsi Menu
                    </label>

                    <textarea
                        name="deskripsi"
                        id="deskripsi"
                        class="form-control-custom"
                        rows="5"
                        placeholder="Masukkan deskripsi makanan..."
                    >{{ old('deskripsi', $menu->deskripsi) }}</textarea>

                    <small class="field-info">
                        Perbarui informasi atau deskripsi menu makanan.
                    </small>

                    @error('deskripsi')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <!-- STATUS -->
                <div class="form-group-custom">
                    <label for="status" class="form-label-custom">
                        Status Menu <span class="required">*</span>
                    </label>

                    <select
                        name="status"
                        id="status"
                        class="form-select-custom"
                        required
                    >
                        <option value="1"
                            {{ old('status', $menu->status ? '1' : '0') == '1' ? 'selected' : '' }}>
                            Aktif
                        </option>

                        <option value="0"
                            {{ old('status', $menu->status ? '1' : '0') == '0' ? 'selected' : '' }}>
                            Nonaktif
                        </option>
                    </select>

                    @error('status')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror

                    <small class="field-info">
                        Tentukan apakah menu dapat digunakan pada paket catering.
                    </small>
                </div>

            </div>

            <!-- FOOTER -->
            <div class="form-footer">
                <a href="{{ route('admin.menu.index') }}" class="btn-cancel">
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
    .isi-menu-form-page,
    .isi-menu-form-page * {
        font-family: 'Poppins', sans-serif !important;
    }

    .isi-menu-form-page {
        width: 100%;
        color: #59452B;
    }

    /* HEADER */
    .isi-menu-form-page .page-heading {
        margin-bottom: 28px;
    }

    .isi-menu-form-page .page-eyebrow {
        color: #918170;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: .5px;
    }

    .isi-menu-form-page .page-heading h1 {
        margin: 7px 0 3px;
        color: #354B3F;
        font-size: 30px;
        font-weight: 700;
    }

    .isi-menu-form-page .page-heading p {
        margin: 0;
        color: #8B7968;
        font-size: 13px;
    }

    /* PANEL */
    .menu-form-panel {
        padding: 30px;
        background: linear-gradient(135deg, #FFF9F0, #F5E6D0);
        border: 1px solid #D2B48C;
        border-radius: 14px;
        box-shadow: 0 5px 18px rgba(93, 73, 56, .05);
    }

    /* FORM HEADER */
    .form-header {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 28px;
        padding-bottom: 22px;
        border-bottom: 1px solid #E5D2B7;
    }

    .form-header-icon {
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        background: #EAD4B5;
        color: #806044;
        border-radius: 11px;
        font-size: 22px;
    }

    .form-header h3 {
        margin: 0 0 5px;
        color: #5D4938;
        font-size: 18px;
        font-weight: 600;
    }

    .form-header p {
        margin: 0;
        color: #99836D;
        font-size: 12px;
    }

    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-left: auto;
        padding: 9px 16px;
        border: 1px solid #D2B48C;
        border-radius: 7px;
        color: #70583F;
        text-decoration: none;
        font-size: 12px;
        white-space: nowrap;
        transition: .2s;
    }

    .btn-back:hover {
        background: #EEDBC1;
        color: #59452B;
    }

    /* FORM GRID */
    .form-grid {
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
        min-height: 130px;
        resize: vertical;
        line-height: 1.7;
    }

    .form-control-custom::placeholder {
        color: #B2A18D;
    }

    .field-info {
        display: block;
        margin-top: 7px;
        color: #99836D;
        font-size: 11px;
    }

    .custom-alert {
        border-radius: 9px;
        font-size: 12px;
    }

    /* FOOTER */
    .form-footer {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 32px;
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

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .menu-form-panel {
            padding: 20px;
        }

        .form-grid {
            grid-template-columns: 1fr;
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
