@extends('layouts.admin')

@section('title', 'Pengaturan Akun | Bliss Bali')

@section('content')

<div class="account-page">

    <!-- Header -->
    <div class="page-heading">
        <div>
            <span class="account-label">PENGATURAN SISTEM</span>
            <h1 class="page-title mt-2">Pengaturan Akun</h1>
            <p>Kelola informasi profil dan keamanan akun administrator Bliss Bali.</p>
        </div>
    </div>

    <!-- Profil Administrator -->
    <div class="account-profile-card">

        <div class="profile-avatar">
            <i class="bi bi-person-fill"></i>
        </div>

        <div class="profile-information">
            <span>AKUN ADMINISTRATOR</span>
            <h3>{{ $admin->name }}</h3>
            <p>{{ $admin->email }}</p>
        </div>

        <div class="profile-status">
            <span class="status-dot"></span>
            Aktif
        </div>

    </div>

    <!-- Pengaturan -->
    <div class="account-content">

        <!-- Informasi Profil -->
        <section class="account-card">

            <div class="card-heading">
                <div class="heading-icon">
                    <i class="bi bi-person-vcard"></i>
                </div>

                <div>
                    <h2>Informasi Profil</h2>
                    <p>Perbarui nama dan alamat email akun administrator.</p>
                </div>
            </div>

            <form action="{{ route('admin.pengaturan.profil.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="name">Nama Administrator</label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $admin->name) }}"
                        placeholder="Masukkan nama administrator"
                        required
                    >

                    @error('name')
                        <small class="error-message">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Alamat Email</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $admin->email) }}"
                        placeholder="Masukkan alamat email"
                        required
                    >

                    @error('email')
                        <small class="error-message">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-save">
                        <i class="bi bi-check-circle"></i>
                        Simpan Perubahan
                    </button>
                </div>

            </form>

        </section>

        <!-- Keamanan Akun -->
        <section class="account-card">

            <div class="card-heading">
                <div class="heading-icon">
                    <i class="bi bi-shield-lock"></i>
                </div>

                <div>
                    <h2>Keamanan Akun</h2>
                    <p>Ubah password untuk menjaga keamanan akun administrator.</p>
                </div>
            </div>

            <form action="{{ route('admin.pengaturan.password.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="current_password">Password Lama</label>

                    <input
                        type="password"
                        id="current_password"
                        name="current_password"
                        placeholder="Masukkan password lama"
                        autocomplete="current-password"
                        required
                    >

                    @error('current_password')
                        <small class="error-message">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Password Baru</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Minimal 8 karakter"
                        autocomplete="new-password"
                        required
                    >

                    @error('password')
                        <small class="error-message">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">
                        Konfirmasi Password Baru
                    </label>

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Masukkan ulang password baru"
                        autocomplete="new-password"
                        required
                    >
                </div>

                <div class="password-note">
                    <i class="bi bi-info-circle"></i>
                    Password baru harus memiliki minimal 8 karakter.
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-save">
                        <i class="bi bi-shield-check"></i>
                        Perbarui Password
                    </button>
                </div>

            </form>

        </section>

    </div>

</div>

@endsection

@push('styles')
<style>
    .account-page {
        padding: 5px 0 35px;
        color: #59452B;
        font-family: 'Poppins', sans-serif;
    }

    .account-page * {
        font-family: 'Poppins', sans-serif;
    }

    .account-page .page-heading {
        background: #FDF5E8;
        margin-bottom: 22px;
    }

    .account-label {
        display: block;
        color: #AD8039;
        font-size: 11px;
        letter-spacing: 1.5px;
        font-weight: 600;
        margin-bottom: 7px;
    }

    .account-page .page-heading p {
        color: #927D65;
        font-size: 13px;
        margin: 5px 0 0;
    }

    /* Profil Administrator */
    .account-profile-card {
        display: flex;
        align-items: center;
        gap: 18px;
        padding: 22px;
        margin-bottom: 23px;
        border: 1px solid #E5C9A5;
        border-radius: 12px;
        background: linear-gradient(110deg, #F5E5D0, #FFFAF2);
    }

    .profile-avatar {
        width: 62px;
        height: 62px;
        flex-shrink: 0;
        border-radius: 50%;
        background: #D6AD87;
        color: #59452B;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
    }

    .profile-information {
        flex: 1;
        min-width: 0;
    }

    .profile-information span {
        color: #AD8039;
        font-size: 10px;
        font-weight: 600;
        letter-spacing: 1.3px;
    }

    .profile-information h3 {
        color: #59452B;
        font-size: 19px;
        font-weight: 600;
        margin: 5px 0;
    }

    .profile-information p {
        color: #927D65;
        font-size: 11px;
        margin: 0;
        overflow-wrap: anywhere;
    }

    .profile-status {
        display: flex;
        align-items: center;
        gap: 7px;
        padding: 7px 12px;
        background: #E5F0E5;
        color: #557B55;
        border: 1px solid #C7D9C3;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 500;
    }

    .status-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #648B55;
    }

    /* Layout Kartu */
    .account-content {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
        align-items: start;
    }

    .account-card {
        min-width: 0;
        padding: 25px;
        background: #FFFDFA;
        border: 1px solid #E9D9C4;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(100, 72, 39, 0.04);
    }

    .card-heading {
        display: flex;
        align-items: center;
        gap: 13px;
        margin-bottom: 25px;
        padding-bottom: 18px;
        border-bottom: 1px solid #EFE4D5;
    }

    .heading-icon {
        width: 43px;
        height: 43px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 9px;
        background: #F1E0C8;
        color: #A77B37;
        font-size: 20px;
    }

    .card-heading h2 {
        color: #59452B;
        font-size: 16px;
        font-weight: 600;
        margin: 0 0 5px;
    }

    .card-heading p {
        color: #927D65;
        font-size: 10px;
        margin: 0;
        line-height: 1.6;
    }

    /* Form */
    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        color: #685239;
        font-size: 11px;
        font-weight: 600;
    }

    .form-group input {
        display: block;
        width: 100%;
        height: 43px;
        padding: 10px 13px;
        border: 1px solid #E3D3BF;
        border-radius: 7px;
        outline: none;
        background: #FFFEFC;
        color: #59452B;
        font-size: 11px;
        transition: 0.2s;
    }

    .form-group input:focus {
        border-color: #C49A60;
        box-shadow: 0 0 0 3px rgba(196, 154, 96, 0.12);
    }

    .form-group input::placeholder {
        color: #B5A58F;
    }

    .error-message {
        display: block;
        color: #B65D4D;
        font-size: 10px;
        margin-top: 6px;
    }

    /* Catatan Password */
    .password-note {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 11px;
        margin: 5px 0 20px;
        border-radius: 7px;
        background: #F5EBD9;
        color: #896B3D;
        font-size: 10px;
        line-height: 1.5;
    }

    /* Tombol */
    .form-actions {
        display: flex;
        justify-content: flex-end;
        padding-top: 8px;
    }

    .btn-save {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 17px;
        border: 1px solid #C49A60;
        border-radius: 7px;
        background: #D6AD87;
        color: #59452B;
        font-size: 11px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.2s;
    }

    .btn-save:hover {
        background: #C99B6F;
        color: #fff;
        transform: translateY(-1px);
    }

    @media (max-width: 1000px) {
        .account-content {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 600px) {
        .profile-avatar {
            width: 52px;
            height: 52px;
            font-size: 23px;
        }

        .profile-information h3 {
            font-size: 16px;
        }

        .profile-status {
            margin-left: 70px;
        }

        .account-profile-card {
            flex-wrap: wrap;
        }

        .account-card {
            padding: 18px;
        }

        .card-heading h2 {
            font-size: 15px;
        }

        .form-actions .btn-save {
            width: 100%;
        }
    }
</style>
@endpush

@push('scripts')
@if(session('success'))
    <div
        id="success-message"
        data-message="{{ session('success') }}"
        hidden>
    </div>
@endif

<script>
document.addEventListener('DOMContentLoaded', function () {

    const successElement = document.getElementById('success-message');

    if (successElement && typeof Swal !== 'undefined') {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: successElement.dataset.message,
            confirmButtonColor: '#AD8039',
            confirmButtonText: 'OK'
        });
    }

});
</script>
@endpush
