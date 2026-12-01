@extends('layouts.admin')

@section('title', 'Pengaturan Akun | Bliss Bali')

@section('content')
<div class="account-page">

    <!-- Header Halaman -->
    <div class="account-header">
        <div>
            <span class="account-label">PENGATURAN SISTEM</span>
            <h1>Pengaturan Akun</h1>
            <p>Kelola informasi profil dan keamanan akun administrator Bliss Bali.</p>
        </div>

        <div class="account-header-icon">
            <i class="bi bi-person-gear"></i>
        </div>
    </div>

    <!-- Informasi Akun -->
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

    <div class="account-content">

        <!-- Form Informasi Profil -->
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

            <form action="{{ route('admin.pengaturan.profil.update') }}"
                  method="POST">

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

        <!-- Form Ubah Password -->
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

            <form action="{{ route('admin.pengaturan.password.update') }}"
                  method="POST">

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
    padding: 10px 0 35px;
    color: #352719;
}

.account-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 25px;
    padding: 10px 0 15px;
}

.account-label {
    display: block;
    color: #a77b37;
    font-size: 10px;
    letter-spacing: 2px;
    font-weight: 600;
    margin-bottom: 8px;
}

.account-header h1 {
    font-family: 'Playfair Display', serif;
    font-size: 32px;
    font-weight: 700;
    margin: 0 0 8px;
}

.account-header p {
    color: #816e55;
    font-size: 13px;
    margin: 0;
}

.account-header-icon {
    width: 58px;
    height: 58px;
    border-radius: 12px;
    background: #f0dfc1;
    color: #a77b37;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 27px;
}

.account-profile-card {
    display: flex;
    align-items: center;
    gap: 18px;
    padding: 22px;
    margin-bottom: 25px;
    border: 1px solid #c99a53;
    border-radius: 10px;
    background: linear-gradient(110deg, #f1dfc1, #fff5e9);
}

.profile-avatar {
    width: 62px;
    height: 62px;
    border-radius: 50%;
    background: #a77b37;
    color: #fff8ed;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 29px;
    flex-shrink: 0;
}

.profile-information {
    flex: 1;
}

.profile-information span {
    color: #98713c;
    font-size: 9px;
    letter-spacing: 1.5px;
}

.profile-information h3 {
    font-family: 'Playfair Display', serif;
    font-size: 21px;
    margin: 4px 0;
}

.profile-information p {
    color: #816e55;
    font-size: 12px;
    margin: 0;
}

.profile-status {
    display: flex;
    align-items: center;
    gap: 7px;
    padding: 7px 12px;
    background: #e5eddf;
    color: #58744f;
    border: 1px solid #b9c9ae;
    border-radius: 20px;
    font-size: 11px;
}

.status-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #648b55;
}

.account-content {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 20px;
    align-items: start;
}

.account-card {
    padding: 25px;
    background: #fffaf3;
    border: 1px solid #d0a05c;
    border-radius: 10px;
    box-shadow: 0 3px 12px rgba(100, 69, 27, .04);
}

.card-heading {
    display: flex;
    align-items: center;
    gap: 13px;
    margin-bottom: 25px;
    padding-bottom: 18px;
    border-bottom: 1px solid #ead8bd;
}

.heading-icon {
    width: 43px;
    height: 43px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 9px;
    background: #a77b37;
    color: white;
    font-size: 20px;
}

.card-heading h2 {
    font-family: 'Playfair Display', serif;
    font-size: 19px;
    font-weight: 700;
    margin: 0 0 5px;
}

.card-heading p {
    color: #816e55;
    font-size: 11px;
    margin: 0;
    line-height: 1.5;
}

.form-group {
    margin-bottom: 19px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    color: #59452c;
    font-size: 12px;
    font-weight: 600;
}

.form-group input {
    display: block;
    width: 100%;
    height: 43px;
    padding: 10px 13px;
    border: 1px solid #ddc8a9;
    border-radius: 6px;
    outline: none;
    background: #fff;
    color: #352719;
    font-family: 'Poppins', sans-serif;
    font-size: 12px;
    transition: .2s;
}

.form-group input:focus {
    border-color: #a77b37;
    box-shadow: 0 0 0 3px rgba(167, 123, 55, .12);
}

.form-group input::placeholder {
    color: #b2a28e;
}

.error-message {
    display: block;
    color: #bd4545;
    font-size: 11px;
    margin-top: 6px;
}

.password-note {
    display: flex;
    align-items: center;
    gap: 7px;
    padding: 11px;
    margin: 5px 0 20px;
    border-radius: 6px;
    background: #f4ead8;
    color: #82663e;
    font-size: 11px;
}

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
    padding: 11px 17px;
    border: none;
    border-radius: 6px;
    background: #a77b37;
    color: #fff;
    font-family: 'Poppins', sans-serif;
    font-size: 11px;
    font-weight: 600;
    cursor: pointer;
    transition: .2s;
}

.btn-save:hover {
    background: #88612b;
    transform: translateY(-1px);
}

@media (max-width: 1000px) {
    .account-content {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 600px) {
    .account-header h1 {
        font-size: 25px;
    }

    .account-header-icon {
        width: 45px;
        height: 45px;
        font-size: 21px;
    }

    .account-profile-card {
        flex-wrap: wrap;
    }

    .profile-status {
        margin-left: 80px;
    }

    .account-card {
        padding: 18px;
    }

    .card-heading h2 {
        font-size: 17px;
    }
}
</style>
@endpush

@push('scripts')

@if (session('success'))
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
            confirmButtonColor: '#a77b37',
            confirmButtonText: 'OK'
        });
    }
});
</script>
@endpush
