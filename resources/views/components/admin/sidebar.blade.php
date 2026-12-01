<div class="sidebar-container">

    <!-- LOGO BLISS BALI -->
    <div class="sidebar-logo">
        <img
            src="{{ asset('images/bliss-logo.png') }}"
            alt="Bliss Bali Catering & Event"
            class="sidebar-logo-image"
        >
    </div>

    <!-- JUDUL MENU -->
    <div class="sidebar-menu-title">Menu Utama</div>

    <!-- NAVIGASI SIDEBAR -->
    <nav class="sidebar-navigation">

        <!-- DASHBOARD -->
        <a href="{{ route('admin.dashboard') }}"
           class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">

            <span class="menu-icon">▦</span>
            <span>Dashboard</span>
        </a>


        <!-- PENGELOLAAN PRODUK -->
        <div class="sidebar-group">

            <button
                class="sidebar-link sidebar-toggle
                {{ request()->routeIs('admin.kategori.*', 'admin.paket.*', 'admin.menu.*') ? 'active' : '' }}"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#produkMenu"
                aria-expanded="{{ request()->routeIs('admin.kategori.*', 'admin.paket.*', 'admin.menu.*') ? 'true' : 'false' }}">

                <span class="menu-icon">⬡</span>
                <span>Pengelolaan Produk</span>
                <span class="menu-arrow">›</span>
            </button>

            <div
                class="collapse {{ request()->routeIs('admin.kategori.*', 'admin.paket.*', 'admin.menu.*') ? 'show' : '' }}"
                id="produkMenu">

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


        <!-- DOKUMENTASI KEGIATAN -->
        <div class="sidebar-group">

            <button
                class="sidebar-link sidebar-toggle
                {{ request()->routeIs('admin.dokumentasi.*', 'admin.komentar.*') ? 'active' : '' }}"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#dokumentasiMenu"
                aria-expanded="{{ request()->routeIs('admin.dokumentasi.*', 'admin.komentar.*') ? 'true' : 'false' }}">

                <span class="menu-icon">▧</span>
                <span>Dokumentasi Kegiatan</span>
                <span class="menu-arrow">›</span>
            </button>

            <div
                class="collapse {{ request()->routeIs('admin.dokumentasi.*', 'admin.komentar.*') ? 'show' : '' }}"
                id="dokumentasiMenu">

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


        <!-- PENGATURAN AKUN -->
        <a href="{{ route('admin.pengaturan.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.pengaturan.*') ? 'active' : '' }}">

            <span class="menu-icon">♙</span>
            <span>Pengaturan Akun</span>
        </a>

    </nav>


    <!-- FOOTER SIDEBAR -->
    <div class="sidebar-footer">

        <div class="footer-profile">

            <!-- INFORMASI ADMIN -->
            <div class="profile-info-wrapper">

                <div class="profile-icon">♙</div>

                <div class="footer-profile-info">
                    <strong>{{ Auth::user()->name ?? 'Admin' }}</strong>
                    <span>Pengelola Utama</span>
                </div>

            </div>


            <!-- TOMBOL LOGOUT -->
            <form action="{{ route('logout') }}"
                  method="POST"
                  class="logout-form">

                @csrf

                <button type="submit" class="logout-link">

                    <span class="logout-icon">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             width="18"
                             height="18"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round">

                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                            <polyline points="16 17 21 12 16 7"/>
                            <line x1="21" y1="12" x2="9" y2="12"/>

                        </svg>

                    </span>

                    <span class="logout-text">Keluar</span>

                </button>

            </form>

        </div>

    </div>

</div>


<style>

/* =====================================
   STRUKTUR SIDEBAR
===================================== */

.sidebar-container {
    flex: 1;
    min-height: 100%;
    display: flex;
    flex-direction: column;
    padding: 25px 19px;
}


/* =====================================
   LOGO
===================================== */

.sidebar-logo {
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 125px;
    padding: 10px;
    flex-shrink: 0;
}

.sidebar-logo-image {
    width: 115px;
    height: 115px;
    object-fit: contain;
    object-position: center;
    display: block;
}


/* =====================================
   JUDUL MENU
===================================== */

.sidebar-menu-title {
    text-align: center;
    margin: 75px 0 28px;
    font-size: 17px;
    flex-shrink: 0;
}


/* =====================================
   NAVIGASI
===================================== */

.sidebar-navigation {
    display: flex;
    flex-direction: column;
    gap: 10px;
    flex-shrink: 0;
}

.sidebar-link {
    width: 100%;
    min-height: 47px;
    padding: 9px 12px;

    display: flex;
    align-items: center;
    gap: 14px;

    color: #17130F;
    background: #FFFFFF;

    border: 1px solid #A77B37;
    border-radius: 5px;

    text-decoration: none;
    font-family: 'Playfair Display', serif;
    font-size: 16px;
    text-align: left;

    transition: .2s;
    cursor: pointer;
}

.sidebar-link:hover {
    background: #F4DDB9;
    border-color: #A77B37;
}

.sidebar-link.active {
    background: var(--gold);
    color: #FFFFFF;
    border-color: #A77B37;
}

.sidebar-link:focus,
.sidebar-link:active {
    outline: none;
    border-color: #A77B37;
    box-shadow: none;
}

.menu-icon {
    width: 25px;
    text-align: center;
    font-family: Arial, sans-serif;
    font-size: 23px;
    line-height: 1;
    flex-shrink: 0;
}

.menu-arrow {
    margin-left: auto;
    font-size: 23px;
    transition: .2s;
}

.sidebar-toggle[aria-expanded="true"] .menu-arrow {
    transform: rotate(90deg);
}


/* =====================================
   SUBMENU
===================================== */

.sidebar-submenu {
    padding: 8px 0 3px 44px;
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.sidebar-submenu a {
    color: #17130F;
    text-decoration: none;
    font-size: 15px;
    position: relative;
}

.sidebar-submenu a::before {
    content: "•";
    position: absolute;
    left: -15px;
}

.sidebar-submenu a:hover,
.sidebar-submenu a.selected {
    color: var(--gold);
}

.sidebar-submenu a.selected::before {
    color: var(--gold);
}


/* =====================================
   FOOTER SIDEBAR
===================================== */

.sidebar-footer {
    margin-top: auto;
    padding: 25px 9px 10px;
    border-top: 1px solid var(--gold);
}


/* =====================================
   PROFIL ADMIN
===================================== */

.footer-profile {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
}

.profile-info-wrapper {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
}

.profile-icon {
    width: 43px;
    height: 43px;

    display: flex;
    align-items: center;
    justify-content: center;

    color: #FFFFFF;
    background: var(--gold);

    font-size: 23px;
    flex-shrink: 0;
}

.footer-profile-info {
    display: flex;
    flex-direction: column;
    line-height: 1.2;
    min-width: 0;
}

.footer-profile-info strong {
    font-size: 14px;
    font-weight: 400;
}

.footer-profile-info span {
    font-size: 11px;
}


/* =====================================
   LOGOUT
===================================== */

.logout-form {
    margin: 0;
    flex-shrink: 0;
}

.logout-link {
    display: flex;
    align-items: center;
    gap: 7px;

    padding: 4px;
    border: none;
    border-radius: 7px;

    background: transparent;
    color: #17130F;

    font-family: 'Playfair Display', serif;
    font-size: 14px;

    cursor: pointer;
    transition: .2s;
}

.logout-icon {
    width: 36px;
    height: 36px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 50%;
    background: var(--gold);
    color: #FFFFFF;

    flex-shrink: 0;
}

.logout-text {
    font-size: 14px;
    font-weight: 600;
    white-space: nowrap;
}

.logout-link:hover {
    color: var(--gold);
}

.logout-link:hover .logout-icon {
    background: #8F682F;
}


/* =====================================
   RESPONSIVE
===================================== */

@media (max-width: 768px) {

    .sidebar-container {
        height: auto;
        min-height: auto;
    }

    .sidebar-menu-title {
        margin-top: 25px;
    }

    .sidebar-footer {
        margin-top: 40px;
    }

}

</style>
