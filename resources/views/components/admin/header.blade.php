<header class="admin-header">
    <div class="header-profile">
        <div class="header-profile-icon">♙</div>

        <div class="header-profile-info">
            <strong>{{ auth()->user()->name }}</strong>
            <span>Pengelola Utama</span>
        </div>
    </div>
</header>

<style>
.admin-header {
    height: 125px;
    padding: 25px 5%;
    display: flex;
    align-items: flex-start;
    justify-content: flex-end;
    position: relative;
    background: var(--cream);
}

.header-profile {
    position: relative;
    z-index: 2;
    display: flex;
    align-items: center;
    gap: 12px;
}

.header-profile-icon {
    width: 43px;
    height: 43px;
    background: var(--gold);
    color: white;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 24px;
    border-radius: 3px;
}

.header-profile-info {
    display: flex;
    flex-direction: column;
    line-height: 1.25;
}

.header-profile-info strong {
    font-size: 15px;
    font-weight: 400;
}

.header-profile-info span {
    font-size: 11px;
}

</style>
