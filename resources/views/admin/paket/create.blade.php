
@extends('layouts.admin')

@section('title', 'Tambah Paket Catering | Bliss Bali')

@section('content')

<div class="paket-create-page">

    <!-- HEADER HALAMAN -->
    <div class="page-heading">
        <span class="page-eyebrow">PENGELOLAAN PRODUK</span>
        <h1>Tambah Paket Catering</h1>
        <p>Tambahkan paket catering baru untuk katalog Bliss Bali.</p>
    </div>

    <!-- FORM PANEL -->
    <div class="page-panel paket-form-panel">

        <div class="form-header">
            <div class="form-header-icon">
                <i class="bi bi-box-seam"></i>
            </div>

            <div>
                <h3>Formulir Paket Catering</h3>
                <p>Lengkapi informasi paket catering di bawah ini.</p>
            </div>

            <a href="{{ route('admin.paket.index') }}" class="btn-back">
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

        <form action="{{ route('admin.paket.store') }}" method="POST">
            @csrf

            <div class="paket-form-grid">

                <!-- KATEGORI -->
                <div class="form-group-custom">
                    <label for="kategori_id" class="form-label-custom">
                        Kategori Paket <span class="required">*</span>
                    </label>

                    <select
                        name="kategori_id"
                        id="kategori_id"
                        class="form-select-custom @error('kategori_id') is-invalid @enderror"
                        required
                    >
                        <option value="">-- Pilih Kategori --</option>

                        @foreach($kategori as $item)
                            <option
                                value="{{ $item->id }}"
                                {{ old('kategori_id') == $item->id ? 'selected' : '' }}
                            >
                                {{ $item->nama_kategori }}
                            </option>
                        @endforeach
                    </select>

                    @if($kategori->isEmpty())
                        <small class="text-danger d-block mt-2">
                            Belum ada kategori aktif. Tambahkan kategori terlebih dahulu.
                        </small>
                    @endif

                    @error('kategori_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <!-- STATUS -->
                <div class="form-group-custom">
                    <label for="status" class="form-label-custom">
                        Status Paket <span class="required">*</span>
                    </label>

                    <select
                        name="status"
                        id="status"
                        class="form-select-custom @error('status') is-invalid @enderror"
                        required
                    >
                        <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>
                            Aktif
                        </option>

                        <option value="0" {{ old('status') === '0' ? 'selected' : '' }}>
                            Nonaktif
                        </option>
                    </select>

                    @error('status')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <!-- NAMA PAKET -->
                <div class="form-group-custom full-width">
                    <label for="nama_paket" class="form-label-custom">
                        Nama Paket <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        name="nama_paket"
                        id="nama_paket"
                        class="form-control-custom @error('nama_paket') is-invalid @enderror"
                        value="{{ old('nama_paket') }}"
                        placeholder="Contoh: Paket Wedding Premium"
                        maxlength="150"
                        required
                    >

                    @error('nama_paket')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <!-- DESKRIPSI SINGKAT -->
                <div class="form-group-custom full-width">
                    <label for="deskripsi_singkat" class="form-label-custom">
                        Deskripsi Singkat
                    </label>

                    <textarea
                        name="deskripsi_singkat"
                        id="deskripsi_singkat"
                        class="form-control-custom"
                        rows="3"
                        placeholder="Masukkan deskripsi singkat paket..."
                    >{{ old('deskripsi_singkat') }}</textarea>

                    <small class="field-info">
                        Deskripsi singkat akan ditampilkan pada daftar paket.
                    </small>
                </div>

                <!-- DESKRIPSI LENGKAP -->
                <div class="form-group-custom full-width">
                    <label for="deskripsi" class="form-label-custom">
                        Deskripsi Lengkap
                    </label>

                    <textarea
                        name="deskripsi"
                        id="deskripsi"
                        class="form-control-custom"
                        rows="5"
                        placeholder="Jelaskan informasi paket catering secara lengkap..."
                    >{{ old('deskripsi') }}</textarea>
                </div>

            </div>

            <!-- ISI MENU -->
            <div class="menu-selection-section">

                <div class="section-title">
                    <div class="section-icon">
                        <i class="bi bi-list-check"></i>
                    </div>

                    <div>
                        <h4>Isi Menu Paket</h4>
                        <p>Pilih menu yang menjadi bagian dari paket catering ini.</p>
                    </div>
                </div>

                <p class="menu-instruction">
                    Kamu dapat memilih lebih dari satu menu untuk setiap paket.
                </p>

                @if($itemMenu->isEmpty())

                    <div class="empty-menu-alert">
                        <i class="bi bi-exclamation-circle"></i>
                        <div>
                            <strong>Belum ada Isi Menu aktif.</strong>
                            <span>Silakan tambahkan Isi Menu terlebih dahulu.</span>
                        </div>
                    </div>

                @else

                    <div class="menu-selection-grid">

                        @foreach($itemMenu as $menu)

                            <label class="menu-option" for="menu_{{ $menu->id }}">

                                <input
                                    class="menu-checkbox"
                                    type="checkbox"
                                    name="item_menu_ids[]"
                                    id="menu_{{ $menu->id }}"
                                    value="{{ $menu->id }}"
                                    {{ in_array($menu->id, old('item_menu_ids', [])) ? 'checked' : '' }}
                                >

                                <span class="custom-check">
                                    <i class="bi bi-check"></i>
                                </span>

                                <div class="menu-option-content">
                                    <strong>{{ $menu->nama_menu }}</strong>

                                    @if($menu->deskripsi)
                                        <small>{{ $menu->deskripsi }}</small>
                                    @else
                                        <small>Belum ada deskripsi menu.</small>
                                    @endif
                                </div>

                            </label>

                        @endforeach

                    </div>

                @endif

                @error('item_menu_ids')
                    <small class="text-danger d-block mt-2">{{ $message }}</small>
                @enderror

                @error('item_menu_ids.*')
                    <small class="text-danger d-block mt-2">{{ $message }}</small>
                @enderror

                @if(!$itemMenu->isEmpty())
                    <div class="selected-menu-info">
                        <i class="bi bi-info-circle"></i>
                        <span id="selected-menu-count">0 menu dipilih</span>
                    </div>
                @endif

            </div>

            <!-- TOMBOL -->
            <div class="form-footer">
                <a href="{{ route('admin.paket.index') }}" class="btn-cancel">
                    Batal
                </a>

                <button type="submit" class="btn-save">
                    <i class="bi bi-check-circle me-2"></i>
                    Simpan Paket
                </button>
            </div>

        </form>

    </div>

</div>

@endsection

@push('styles')
<style>
    /* =================================
       FONT DAN DASAR
    ================================= */

    .paket-create-page {
        font-family: 'Poppins', sans-serif;
        color: #59452B;
    }

    .paket-create-page * {
        font-family: 'Poppins', sans-serif;
    }

    /* =================================
       HEADER
    ================================= */

    .paket-create-page .page-heading {
        margin-bottom: 28px;
    }

    .paket-create-page .page-eyebrow {
        font-size: 12px;
        font-weight: 600;
        letter-spacing: .5px;
        color: #8B887D;
    }

    .paket-create-page .page-heading h1 {
        margin: 7px 0 3px;
        color: #354B3F;
        font-size: 30px;
        font-weight: 700;
    }

    .paket-create-page .page-heading p {
        margin: 0;
        color: #8B887D;
        font-size: 13px;
    }

    /* =================================
       PANEL
    ================================= */

    .paket-form-panel {
        padding: 30px;
        background: linear-gradient(135deg, #FFF9F0, #F5E6D0);
        border: 1px solid #D2B48C;
        border-radius: 14px;
        box-shadow: 0 5px 18px rgba(93, 73, 56, .06);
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

    .form-header h3 {
        margin: 0 0 5px;
        color: #5D4938;
        font-size: 19px;
        font-weight: 600;
    }

    .form-header p {
        margin: 0;
        color: #8B7968;
        font-size: 12px;
    }

    .btn-back {
        margin-left: auto;
        padding: 9px 17px;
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

    .custom-alert {
        border-radius: 9px;
        font-size: 12px;
    }

    /* =================================
       FORM GRID
    ================================= */

    .paket-form-grid {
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
        resize: vertical;
        min-height: 100px;
    }

    .field-info {
        display: block;
        margin-top: 7px;
        color: #917D68;
        font-size: 11px;
    }

    /* =================================
       PEMILIHAN MENU
    ================================= */

    .menu-selection-section {
        margin-top: 32px;
        padding: 23px;
        border: 1px solid #E2CCAD;
        border-radius: 11px;
        background: #FFF9F0;
    }

    .section-title {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .section-icon {
        width: 43px;
        height: 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 9px;
        background: #EAD9C1;
        color: #896743;
        font-size: 20px;
    }

    .section-title h4 {
        margin: 0 0 4px;
        color: #5D4938;
        font-size: 16px;
        font-weight: 600;
    }

    .section-title p {
        margin: 0;
        color: #917D68;
        font-size: 11px;
    }

    .menu-instruction {
        margin: 17px 0;
        color: #8B7968;
        font-size: 11px;
    }

    .menu-selection-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .menu-option {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 16px;
        border: 1px solid #E0CCAE;
        border-radius: 9px;
        background: #FFFCF7;
        cursor: pointer;
        transition: .2s;
    }

    .menu-option:hover {
        background: #F9EEDC;
        border-color: #C9A77E;
    }

    .menu-checkbox {
        position: absolute;
        opacity: 0;
        width: 1px;
        height: 1px;
    }

    .custom-check {
        width: 19px;
        height: 19px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        margin-top: 1px;
        border: 1px solid #C9AD88;
        border-radius: 5px;
        background: #FFFDF9;
        color: transparent;
        font-size: 13px;
        transition: .2s;
    }

    .menu-checkbox:checked + .custom-check {
        background: #C99B70;
        border-color: #B98D5E;
        color: #FFFFFF;
    }

    .menu-checkbox:focus-visible + .custom-check {
        outline: 3px solid rgba(189, 150, 107, .3);
    }

    .menu-option:has(.menu-checkbox:checked) {
        background: #F4E8D5;
        border-color: #C99B70;
    }

    .menu-option-content {
        display: flex;
        flex-direction: column;
        gap: 5px;
        min-width: 0;
    }

    .menu-option-content strong {
        color: #624D38;
        font-size: 12px;
        font-weight: 600;
    }

    .menu-option-content small {
        color: #99836D;
        font-size: 10px;
        line-height: 1.6;
    }

    .selected-menu-info {
        display: flex;
        align-items: center;
        gap: 7px;
        margin-top: 17px;
        color: #917D68;
        font-size: 11px;
    }

    .selected-menu-info i {
        color: #AD895F;
    }

    /* =================================
       EMPTY MENU
    ================================= */

    .empty-menu-alert {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 17px;
        border: 1px solid #E5D1A8;
        border-radius: 8px;
        background: #FFF3D9;
        color: #8A6A37;
    }

    .empty-menu-alert > i {
        font-size: 21px;
    }

    .empty-menu-alert div {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .empty-menu-alert strong {
        font-size: 12px;
    }

    .empty-menu-alert span {
        font-size: 11px;
    }

    /* =================================
       FOOTER FORM
    ================================= */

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

    /* =================================
       RESPONSIVE
    ================================= */

    @media (max-width: 768px) {
        .paket-form-panel {
            padding: 20px;
        }

        .paket-form-grid,
        .menu-selection-grid {
            grid-template-columns: 1fr;
        }

        .form-header {
            flex-wrap: wrap;
        }

        .btn-back {
            margin-left: 0;
        }

        .menu-selection-section {
            padding: 16px;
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

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const menuCheckboxes = document.querySelectorAll('.menu-checkbox');
    const selectedMenuCount = document.getElementById('selected-menu-count');

    function updateSelectedMenuCount() {
        if (!selectedMenuCount) {
            return;
        }

        const totalSelected = document.querySelectorAll('.menu-checkbox:checked').length;

        selectedMenuCount.textContent = totalSelected + ' menu dipilih';
    }

    menuCheckboxes.forEach(function (checkbox) {
        checkbox.addEventListener('change', updateSelectedMenuCount);
    });

    updateSelectedMenuCount();

});
</script>
@endpush
