<!DOCTYPE html>
<html>
<head>
    <title>Hewan Peliharaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #eef1f5;
        }
        .sidebar {
            width: 240px;
            min-height: 100vh;
            background: #1f2937;
            padding-top: 20px;
            position: fixed;
        }
        .sidebar a {
            color: #d1d5db;
            display: block;
            padding: 12px 20px;
            text-decoration: none;
            font-size: 15px;
        }
        .sidebar a:hover {
            background: #374151;
            color: white;
        }
        .content {
            margin-left: 260px;
            padding: 25px;
        }
        .card {
            border-radius: 10px;
        }
    </style>
</head>

<body>

    @include('partials.sidebar')
    @include('partials.navbar')

    <div class="content">
        @yield('content')
    </div>

</body>
</html>

