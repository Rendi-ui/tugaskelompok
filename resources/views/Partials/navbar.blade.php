<nav class="navbar navbar-expand-lg shadow-sm custom-navbar">
    <div class="container-fluid">

        <!-- LOGO -->
        <a class="navbar-brand d-flex align-items-center" href="#">
            <span class="logo-box me-2">🐾</span>
            <span class="fw-bold">Hewan Peliharaan</span>
        </a>

        <!-- BUTTON MOBILE -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- MENU -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link nav-item-custom" href="/hewan">Data Hewan</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link nav-item-custom" href="/pemilik">Pemilik</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link nav-item-custom" href="/jenis-hewan">Jenis Hewan</a>
                </li>

            </ul>
        </div>
    </div>
</nav>

<style>
    /* === NAVBAR STYLE === */
    .custom-navbar {
        background: #ffffff;
        padding: 12px 20px;
        border-bottom: 2px solid #e5e7eb;
        position: sticky;
        top: 0;
        z-index: 999;
    }

    .logo-box {
        background: #feffff;
        color: white;
        padding: 6px 10px;
        border-radius: 6px;
        font-size: 18px;
    }

    .nav-item-custom {
        margin-left: 15px;
        font-weight: 500;
        color: #374151 !important;
        transition: .25s;
        border-radius: 6px;
        padding: 8px 12px !important;
    }

    .nav-item-custom:hover {
        background: #2563eb;
        color: white !important;
        transform: translateY(-2px);
    }

    .navbar-brand {
        font-size: 20px;
        color: #111827 !important;
    }
</style>
