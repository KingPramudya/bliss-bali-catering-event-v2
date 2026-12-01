@extends('layouts.admin')

@section('title', 'Edit Komentar | Bliss Bali')

@section('content')

<div class="page-heading">
    <div>
        <span class="page-eyebrow">PENGELOLAAN KONTEN</span>
        <h1 class="page-title mt-2">Edit Komentar Pelanggan</h1>
        <p>Perbarui informasi komentar pelanggan Bliss Bali.</p>
    </div>
</div>

<div class="page-panel">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h3 class="page-title mb-1">Formulir Edit Komentar</h3>
            <p class="text-muted mb-0">
                Ubah informasi komentar pelanggan di bawah ini.
            </p>
        </div>

        <a href="{{ route('admin.komentar.index') }}" class="btn btn-outline-secondary">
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

    <form action="{{ route('admin.komentar.update', $komentar->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="nama_pelanggan" class="form-label">
                Nama Pelanggan <span class="text-danger">*</span>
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
        </div>

        <div class="mb-4">
            <label for="isi_komentar" class="form-label">
                Isi Komentar <span class="text-danger">*</span>
            </label>

            <textarea
                name="isi_komentar"
                id="isi_komentar"
                class="form-control"
                rows="5"
                required
            >{{ old('isi_komentar', $komentar->isi_komentar) }}</textarea>
        </div>

        <div class="mb-4">
            <label for="status" class="form-label">
                Status Komentar <span class="text-danger">*</span>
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
        </div>

        <hr class="my-4">

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('admin.komentar.index') }}" class="btn btn-outline-secondary">
                Batal
            </a>

            <button type="submit" class="btn btn-gold">
                Simpan Perubahan
            </button>
        </div>

    </form>

</div>

@endsection
