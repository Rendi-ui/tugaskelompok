<!DOCTYPE html>
<html>
<head>
    <title>Hewan Peliharaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #eef2f7;
        }
        .navbar-custom {
            background: white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .nav-link.active {
            background: #00aaff !important;
            color: white !important;
            border-radius: 20px;
            padding: 6px 18px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-custom px-4 py-3">
    <h4 class="fw-bold me-4">🐾 Hewan Peliharaan</h4>

    <div>
        <a class="nav-link d-inline mx-1 {{ request()->is('hewan') ? 'active' : '' }}" href="/hewan">Hewan</a>
        <a class="nav-link d-inline mx-1 {{ request()->is('jenis*') ? 'active' : '' }}" href="/jenis">Jenis Hewan</a>
        <a class="nav-link d-inline mx-1 {{ request()->is('pemilik*') ? 'active' : '' }}" href="/pemilik">Pemilik</a>
        <a href="{{ route('hewan.create') }}" class="btn btn-success ms-3">+ Tambah Hewan</a>
    </div>
</nav>

<div class="container py-4">
    @yield('content')
</div>

</body>
</html>
