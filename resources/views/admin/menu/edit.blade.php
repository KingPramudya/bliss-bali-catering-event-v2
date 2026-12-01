@extends('layouts.admin')

@section('title', 'Edit Isi Menu | Bliss Bali')

@section('content')

<div class="page-heading">
    <div>
        <span class="page-eyebrow">PENGELOLAAN PRODUK</span>
        <h1 class="page-title mt-2">Edit Isi Menu</h1>
        <p>Perbarui informasi item menu Bliss Bali.</p>
    </div>
</div>

<div class="page-panel">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h3 class="page-title mb-1">Formulir Edit Menu</h3>
            <p class="text-muted mb-0">
                Ubah informasi menu sesuai kebutuhan.
            </p>
        </div>

        <a href="{{ route('admin.menu.index') }}" class="btn btn-outline-secondary">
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

    <form
        action="{{ route('admin.menu.update', $menu->id) }}"
        method="POST"
    >
        @csrf
        @method('PUT')

        <!-- Nama Menu -->
        <div class="mb-4">
            <label for="nama_menu" class="form-label">
                Nama Menu <span class="text-danger">*</span>
            </label>

            <input
                type="text"
                name="nama_menu"
                id="nama_menu"
                class="form-control"
                value="{{ old('nama_menu', $menu->nama_menu) }}"
                maxlength="150"
                required
            >
        </div>

        <!-- Deskripsi -->
        <div class="mb-4">
            <label for="deskripsi" class="form-label">
                Deskripsi Menu
            </label>

            <textarea
                name="deskripsi"
                id="deskripsi"
                class="form-control"
                rows="4"
                placeholder="Masukkan deskripsi makanan..."
            >{{ old('deskripsi', $menu->deskripsi) }}</textarea>
        </div>

        <!-- Status -->
        <div class="mb-4">
            <label for="status" class="form-label">
                Status Menu <span class="text-danger">*</span>
            </label>

            <select name="status" id="status" class="form-select" required>
                <option value="1" {{ old('status', $menu->status ? '1' : '0') == '1' ? 'selected' : '' }}>
                    Aktif
                </option>

                <option value="0" {{ old('status', $menu->status ? '1' : '0') == '0' ? 'selected' : '' }}>
                    Nonaktif
                </option>
            </select>
        </div>

        <hr class="my-4">

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('admin.menu.index') }}" class="btn btn-outline-secondary">
                Batal
            </a>

            <button type="submit" class="btn btn-gold">
                Simpan Perubahan
            </button>
        </div>

    </form>

</div>

@endsection
