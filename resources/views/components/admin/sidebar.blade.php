
<div class="sidebar-container">

    {{-- BRAND --}}
    <div class="sidebar-brand">
        <img
            src="{{ asset('images/bliss-logo.png') }}"
            alt="Bliss Bali Catering & Event"
            class="sidebar-logo-image"
        >

        <div class="brand-information">
            <strong>BLISS BALI</strong>
            <span>Catering & Event</span>
        </div>
    </div>

    {{-- MAIN MENU --}}
    <div class="sidebar-section-label">MAIN MENU</div>

    <nav class="sidebar-navigation">

        {{-- DASHBOARD --}}
        <a href="{{ route('admin.dashboard') }}"
           class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <span class="menu-icon"><i class="bi bi-grid-1x2-fill"></i></span>
            <span>Dashboard</span>
        </a>

        {{-- PESANAN --}}
        <a href="{{ route('admin.pesanan.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.pesanan.*') ? 'active' : '' }}">
            <span class="menu-icon"><i class="bi bi-bag-check"></i></span>
            <span>Pesanan</span>
        </a>

        {{-- PENGELOLAAN PRODUK --}}
        <div class="sidebar-group">

            <button
                class="sidebar-link sidebar-toggle {{ request()->routeIs('admin.kategori.*', 'admin.paket.*', 'admin.menu.*') ? 'active' : '' }}"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#produkMenu"
                aria-expanded="{{ request()->routeIs('admin.kategori.*', 'admin.paket.*', 'admin.menu.*') ? 'true' : 'false' }}"
            >
                <span class="menu-icon"><i class="bi bi-box-seam"></i></span>
                <span>Pengelolaan Produk</span>
                <i class="bi bi-chevron-down menu-arrow"></i>
            </button>

            <div
                class="collapse {{ request()->routeIs('admin.kategori.*', 'admin.paket.*', 'admin.menu.*') ? 'show' : '' }}"
                id="produkMenu"
            >
                <div class="sidebar-submenu">

                    <a href="{{ route('admin.kategori.index') }}"
                       class="{{ request()->routeIs('admin.kategori.*') ? 'selected' : '' }}">
                        Kategori Produk
                    </a>

                    <a href="{{ route('admin.paket.index') }}"
                       class="{{ request()->routeIs('admin.paket.*') ? 'selected' : '' }}">
                        Daftar Paket
                    </a>

                    <a href="{{ route('admin.menu.index') }}"
                       class="{{ request()->routeIs('admin.menu.*') ? 'selected' : '' }}">
                        Isi Menu
                    </a>

                </div>
            </div>
        </div>

        {{-- DOKUMENTASI KEGIATAN --}}
        <div class="sidebar-group">

            <button
                class="sidebar-link sidebar-toggle {{ request()->routeIs('admin.dokumentasi.*', 'admin.komentar.*') ? 'active' : '' }}"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#dokumentasiMenu"
                aria-expanded="{{ request()->routeIs('admin.dokumentasi.*', 'admin.komentar.*') ? 'true' : 'false' }}"
            >
                <span class="menu-icon"><i class="bi bi-images"></i></span>
                <span>Dokumentasi Kegiatan</span>
                <i class="bi bi-chevron-down menu-arrow"></i>
            </button>

            <div
                class="collapse {{ request()->routeIs('admin.dokumentasi.*', 'admin.komentar.*') ? 'show' : '' }}"
                id="dokumentasiMenu"
            >
                <div class="sidebar-submenu">

                    <a href="{{ route('admin.dokumentasi.index') }}"
                       class="{{ request()->routeIs('admin.dokumentasi.*') ? 'selected' : '' }}">
                        Foto Kegiatan
                    </a>

                    <a href="{{ route('admin.komentar.index') }}"
                       class="{{ request()->routeIs('admin.komentar.*') ? 'selected' : '' }}">
                        Komentar Pelanggan
                    </a>

                </div>
            </div>
        </div>

        {{-- PREFERENCES --}}
        <div class="sidebar-section-label secondary-label">
            PREFERENCES
        </div>

        {{-- PENGATURAN AKUN --}}
        <a href="{{ route('admin.pengaturan.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.pengaturan.*') ? 'active' : '' }}">
            <span class="menu-icon"><i class="bi bi-gear"></i></span>
            <span>Pengaturan Akun</span>
        </a>

    </nav>

    {{-- FOOTER ADMIN --}}
    <div class="sidebar-footer">

        <div class="footer-account-row">

            <div class="footer-profile">

                <div class="profile-avatar">
                    <i class="bi bi-person-fill"></i>
                </div>

                <div class="footer-profile-info">
                    <strong>{{ Auth::user()->name ?? 'Admin' }}</strong>
                    <span>Administrator</span>
                </div>

            </div>

            {{-- LOGOUT --}}
            <form action="{{ route('logout') }}" method="POST" class="logout-form">
                @csrf

                <button
                    type="submit"
                    class="logout-button"
                    title="Keluar dari akun"
                    aria-label="Keluar dari akun"
                >
                    <i class="bi bi-box-arrow-right"></i>
                </button>
            </form>

        </div>

        <div class="sidebar-version">
            BLISS BALI ADMIN PANEL
        </div>

    </div>

</div>

<style>

/* =====================================
   SOFT APRICOT & CHAMPAGNE COLOR SYSTEM
===================================== */

:root {
    --sidebar-dark: #D6AD87;
    --sidebar-medium: #E6C69F;
    --sidebar-light: #EBD2B1;

    --sidebar-gold: #F4E2C5;
    --sidebar-gold-light: #F8EBD5;

    --sidebar-text: #5D4938;
    --sidebar-muted: #725B48;

    --sidebar-border: rgba(255, 255, 255, .45);
}

/* =====================================
   SIDEBAR BASE
===================================== */

.sidebar-container {
    width: 100%;
    min-height: 100%;
    display: flex;
    flex-direction: column;
    padding: 25px 17px 15px;
    background: var(--sidebar-dark);
    color: var(--sidebar-text);
    font-family: 'Poppins', sans-serif;
}

/* =====================================
   BRAND
===================================== */

.sidebar-brand {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 4px 8px 23px;
    border-bottom: 1px solid var(--sidebar-border);
}

.sidebar-logo-image {
    width: 53px;
    height: 53px;
    object-fit: contain;
    border-radius: 50%;
    background: #FFFFFF;
    flex-shrink: 0;
}

.brand-information {
    display: flex;
    flex-direction: column;
    gap: 3px;
}

.brand-information strong {
    color: #5D4938;
    font-size: 15px;
    font-weight: 700;
    letter-spacing: 1px;
}

.brand-information span {
    color: var(--sidebar-muted);
    font-size: 10px;
}

/* =====================================
   SECTION LABEL
===================================== */

.sidebar-section-label {
    margin: 26px 10px 11px;
    color: #725B48;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1.3px;
}

.secondary-label {
    margin-top: 25px;
}

/* =====================================
   NAVIGATION
===================================== */

.sidebar-navigation {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.sidebar-link {
    width: 100%;
    min-height: 45px;
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 11px 12px;
    color: var(--sidebar-text);
    background: transparent;
    border: 1px solid transparent;
    border-radius: 8px;
    text-decoration: none;
    text-align: left;
    font-family: 'Poppins', sans-serif;
    font-size: 12px;
    font-weight: 500;
    cursor: pointer;
    transition: all .2s ease;
}

.sidebar-link:hover {
    color: #594532;
    background: var(--sidebar-medium);
    border-color: rgba(255, 255, 255, .4);
}

.sidebar-link.active {
    color: #594532;
    background: var(--sidebar-gold);
    border-color: var(--sidebar-gold-light);
    font-weight: 700;
    box-shadow: 0 3px 10px rgba(90, 65, 35, .08);
}

.menu-icon {
    width: 22px;
    display: flex;
    justify-content: center;
    align-items: center;
    flex-shrink: 0;
    font-size: 16px;
}

.sidebar-link.active .menu-icon {
    color: #594532;
}

.menu-arrow {
    margin-left: auto;
    font-size: 11px;
    transition: transform .2s ease;
}

.sidebar-toggle[aria-expanded="true"] .menu-arrow {
    transform: rotate(180deg);
}

/* =====================================
   SUBMENU
===================================== */

.sidebar-submenu {
    display: flex;
    flex-direction: column;
    gap: 3px;
    margin: 5px 0 7px 22px;
    padding: 5px 0 5px 17px;
    border-left: 1px solid var(--sidebar-gold-light);
}

.sidebar-submenu a {
    display: block;
    padding: 9px 10px;
    color: var(--sidebar-muted);
    border-radius: 6px;
    text-decoration: none;
    font-family: 'Poppins', sans-serif;
    font-size: 11px;
    transition: all .2s ease;
}

.sidebar-submenu a:hover {
    color: #594532;
    background: var(--sidebar-medium);
}

.sidebar-submenu a.selected {
    color: #594532;
    background: var(--sidebar-gold);
    font-weight: 600;
}

/* =====================================
   FOOTER
===================================== */

.sidebar-footer {
    margin-top: auto;
    padding: 17px 5px 0;
    border-top: 1px solid var(--sidebar-border);
}

.footer-account-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
}

.footer-profile {
    display: flex;
    align-items: center;
    gap: 9px;
    flex: 1;
    min-width: 0;
}

.profile-avatar {
    width: 37px;
    height: 37px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    color: #594532;
    background: var(--sidebar-gold);
    border-radius: 9px;
    font-size: 17px;
}

.footer-profile-info {
    display: flex;
    flex-direction: column;
    min-width: 0;
    gap: 2px;
}

.footer-profile-info strong {
    overflow: hidden;
    color: #5D4938;
    font-size: 10px;
    font-weight: 600;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.footer-profile-info span {
    color: var(--sidebar-muted);
    font-size: 9px;
}

/* =====================================
   LOGOUT
===================================== */

.logout-form {
    flex-shrink: 0;
    margin: 0;
}

.logout-button {
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #725B48;
    background: rgba(255, 255, 255, .25);
    border: 1px solid rgba(255, 255, 255, .45);
    border-radius: 8px;
    font-size: 17px;
    cursor: pointer;
    transition: all .2s ease;
}

.logout-button:hover {
    color: #594532;
    background: var(--sidebar-gold);
    border-color: var(--sidebar-gold);
}

/* =====================================
   VERSION
===================================== */

.sidebar-version {
    margin-top: 15px;
    color: var(--sidebar-muted);
    font-size: 8px;
    letter-spacing: 1px;
    text-align: center;
}

/* =====================================
   RESPONSIVE
===================================== */

@media (max-width: 768px) {
    .sidebar-container {
        min-height: auto;
    }

    .sidebar-section-label {
        margin-top: 18px;
    }

    .sidebar-footer {
        margin-top: 25px;
    }
}

</style>
