
@extends('layouts.admin')

@section('title', 'Edit Komentar | Bliss Bali')

@section('content')

<div class="komentar-form-page">

    <div class="page-heading">
        <div>
            <span class="page-eyebrow">PENGELOLAAN KONTEN</span>
            <h1 class="page-title mt-2">Edit Komentar Pelanggan</h1>
            <p>Perbarui informasi komentar pelanggan Bliss Bali.</p>
        </div>
    </div>

    <div class="page-panel">

        <div class="form-header">
            <div>
                <h3>Formulir Edit Komentar</h3>
                <p>Ubah informasi komentar pelanggan di bawah ini.</p>
            </div>

            <a href="{{ route('admin.komentar.index') }}" class="btn-kembali">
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

        <form action="{{ route('admin.komentar.update', $komentar->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-section">

                <div class="form-group">
                    <label for="nama_pelanggan" class="form-label">
                        Nama Pelanggan <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        name="nama_pelanggan"
                        id="nama_pelanggan"
                        class="form-control"
                        value="{{ old('nama_pelanggan', $komentar->nama_pelanggan) }}"
                        maxlength="150"
                        required
                    >

                    @error('nama_pelanggan')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="isi_komentar" class="form-label">
                        Isi Komentar <span class="required">*</span>
                    </label>

                    <textarea
                        name="isi_komentar"
                        id="isi_komentar"
                        class="form-control"
                        rows="5"
                        required
                    >{{ old('isi_komentar', $komentar->isi_komentar) }}</textarea>

                    @error('isi_komentar')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="status" class="form-label">
                        Status Komentar <span class="required">*</span>
                    </label>

                    <select name="status" id="status" class="form-select" required>
                        <option value="1"
                            {{ old('status', (string) $komentar->status) === '1' ? 'selected' : '' }}>
                            Aktif
                        </option>

                        <option value="0"
                            {{ old('status', (string) $komentar->status) === '0' ? 'selected' : '' }}>
                            Nonaktif
                        </option>
                    </select>

                    @error('status')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

            </div>

            <div class="form-footer">
                <a href="{{ route('admin.komentar.index') }}" class="btn-batal">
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
    .komentar-form-page {
        font-family: 'Poppins', sans-serif;
        color: #59452B;
    }

    .komentar-form-page .page-heading {
        background: #FDF5E8;
    }

    .komentar-form-page .page-title,
    .komentar-form-page h1,
    .komentar-form-page h2,
    .komentar-form-page h3,
    .komentar-form-page h4,
    .komentar-form-page p,
    .komentar-form-page label,
    .komentar-form-page input,
    .komentar-form-page textarea,
    .komentar-form-page select,
    .komentar-form-page button,
    .komentar-form-page a,
    .komentar-form-page small {
        font-family: 'Poppins', sans-serif;
    }

    .komentar-form-page .page-eyebrow {
        color: #AD8039;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 1.5px;
    }

    .komentar-form-page .page-heading p {
        color: #927D65;
        font-size: 13px;
        margin-top: 5px;
    }

    .komentar-form-page .page-panel {
        padding: 26px;
        background: #FFFDFA;
        border: 1px solid #E9D9C4;
        border-radius: 13px;
        box-shadow: 0 3px 12px rgba(100, 72, 39, 0.04);
    }

    .komentar-form-page .form-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 27px;
    }

    .komentar-form-page .form-header h3 {
        color: #59452B;
        font-size: 17px;
        font-weight: 600;
        margin-bottom: 6px;
    }

    .komentar-form-page .form-header p {
        color: #9A8872;
        font-size: 11px;
        margin-bottom: 0;
    }

    .komentar-form-page .btn-kembali {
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

    .komentar-form-page .btn-kembali:hover {
        background: #F5E8D6;
        color: #59452B;
    }

    .komentar-form-page .custom-alert {
        border: none;
        border-radius: 8px;
        font-size: 11px;
        margin-bottom: 24px;
    }

    .komentar-form-page .custom-alert ul {
        padding-left: 20px;
    }

    .komentar-form-page .form-section {
        max-width: 850px;
    }

    .komentar-form-page .form-group {
        margin-bottom: 23px;
    }

    .komentar-form-page .form-label {
        display: block;
        margin-bottom: 9px;
        color: #685239;
        font-size: 12px;
        font-weight: 600;
    }

    .komentar-form-page .required {
        color: #B65D4D;
    }

    .komentar-form-page .form-control,
    .komentar-form-page .form-select {
        min-height: 43px;
        padding: 10px 13px;
        border: 1px solid #E3D3BF;
        border-radius: 7px;
        background-color: #FFFEFC;
        color: #59452B;
        font-size: 11px;
        box-shadow: none;
    }

    .komentar-form-page textarea.form-control {
        min-height: 125px;
        resize: vertical;
    }

    .komentar-form-page .form-control:focus,
    .komentar-form-page .form-select:focus {
        border-color: #C49A60;
        box-shadow: 0 0 0 3px rgba(196, 154, 96, 0.12);
    }

    .komentar-form-page .form-control::placeholder {
        color: #B5A58F;
    }

    .komentar-form-page .field-error {
        display: block;
        margin-top: 6px;
        color: #B65D4D;
        font-size: 10px;
    }

    .komentar-form-page .form-footer {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 9px;
        padding-top: 22px;
        margin-top: 28px;
        border-top: 1px solid #EFE4D5;
    }

    .komentar-form-page .btn-batal,
    .komentar-form-page .btn-simpan {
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

    .komentar-form-page .btn-batal {
        border: 1px solid #D8C5AC;
        background: #fffdf9;
        color: #806B52;
    }

    .komentar-form-page .btn-batal:hover {
        background: #F5E8D6;
        color: #59452B;
    }

    .komentar-form-page .btn-simpan {
        border: 1px solid #C49A60;
        background: #D6AD87;
        color: #59452B;
        cursor: pointer;
    }

    .komentar-form-page .btn-simpan:hover {
        background: #C99B6F;
        color: #fff;
    }

    @media (max-width: 768px) {
        .komentar-form-page .page-panel {
            padding: 17px;
        }

        .komentar-form-page .form-header {
            align-items: flex-start;
        }

        .komentar-form-page .form-footer {
            flex-wrap: wrap;
        }

        .komentar-form-page .btn-batal,
        .komentar-form-page .btn-simpan {
            flex: 1;
        }
    }
</style>
@endpush
