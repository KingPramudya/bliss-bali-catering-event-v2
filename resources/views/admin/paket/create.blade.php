@extends('layouts.admin')

@section('title', 'Tambah Paket Catering | Bliss Bali')

@section('content')

<div class="page-heading">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <span class="page-eyebrow">PENGELOLAAN PRODUK</span>
            <h1 class="page-title mt-2">Tambah Paket Catering</h1>
            <p>Tambahkan paket catering baru untuk katalog Bliss Bali.</p>
        </div>
    </div>
</div>

<div class="page-panel">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h3 class="page-title mb-1">Formulir Paket Catering</h3>
            <p class="text-muted mb-0">
                Lengkapi informasi paket catering di bawah ini.
            </p>
        </div>

        <a href="{{ route('admin.paket.index') }}" class="btn btn-outline-secondary">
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

    <form action="{{ route('admin.paket.store') }}" method="POST">
        @csrf

        <!-- Kategori -->
        <div class="mb-4">
            <label for="kategori_id" class="form-label">
                Kategori Paket <span class="text-danger">*</span>
            </label>

            <select name="kategori_id" id="kategori_id" class="form-select" required>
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
                <small class="text-danger">
                    Belum ada kategori aktif. Tambahkan kategori terlebih dahulu.
                </small>
            @endif
        </div>

        <!-- Nama Paket -->
        <div class="mb-4">
            <label for="nama_paket" class="form-label">
                Nama Paket <span class="text-danger">*</span>
            </label>

            <input
                type="text"
                name="nama_paket"
                id="nama_paket"
                class="form-control"
                value="{{ old('nama_paket') }}"
                placeholder="Contoh: Paket Wedding Premium"
                maxlength="150"
                required
            >
        </div>

        <!-- Deskripsi Singkat -->
        <div class="mb-4">
            <label for="deskripsi_singkat" class="form-label">
                Deskripsi Singkat
            </label>

            <textarea
                name="deskripsi_singkat"
                id="deskripsi_singkat"
                class="form-control"
                rows="3"
                placeholder="Masukkan deskripsi singkat paket..."
            >{{ old('deskripsi_singkat') }}</textarea>

            <small class="text-muted">
                Deskripsi singkat akan ditampilkan pada daftar paket.
            </small>
        </div>

        <!-- Deskripsi Lengkap -->
        <div class="mb-4">
            <label for="deskripsi" class="form-label">
                Deskripsi Lengkap
            </label>

            <textarea
                name="deskripsi"
                id="deskripsi"
                class="form-control"
                rows="5"
                placeholder="Jelaskan informasi paket catering secara lengkap..."
            >{{ old('deskripsi') }}</textarea>
        </div>

        <!-- Pilihan Isi Menu -->
        <div class="mb-4">
            <label class="form-label">
                Isi Menu Paket
            </label>

            <p class="text-muted mb-3">
                Pilih menu yang akan dimasukkan ke dalam paket catering ini.
                Kamu dapat memilih lebih dari satu menu.
            </p>

            @if($itemMenu->isEmpty())
                <div class="alert alert-warning">
                    Belum ada Isi Menu aktif.
                    Silakan tambahkan Isi Menu terlebih dahulu.
                </div>
            @else
                <div class="row g-3">
                    @foreach($itemMenu as $menu)
                        <div class="col-md-6">
                            <div class="border rounded p-3 h-100">
                                <div class="form-check">
                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        name="item_menu_ids[]"
                                        id="menu_{{ $menu->id }}"
                                        value="{{ $menu->id }}"
                                        {{ in_array($menu->id, old('item_menu_ids', [])) ? 'checked' : '' }}
                                    >

                                    <label
                                        class="form-check-label fw-semibold"
                                        for="menu_{{ $menu->id }}"
                                    >
                                        {{ $menu->nama_menu }}
                                    </label>
                                </div>

                                @if($menu->deskripsi)
                                    <small class="text-muted d-block mt-2">
                                        {{ $menu->deskripsi }}
                                    </small>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Status -->
        <div class="mb-4">
            <label for="status" class="form-label">
                Status Paket <span class="text-danger">*</span>
            </label>

            <select name="status" id="status" class="form-select" required>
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
            <a href="{{ route('admin.paket.index') }}" class="btn btn-outline-secondary">
                Batal
            </a>

            <button type="submit" class="btn btn-gold">
                Simpan Paket
            </button>
        </div>

    </form>

</div>

@endsection
