<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>penyewaan motor</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            overflow-x: hidden;
        }
        .sidebar {
            width: 230px;
            height: 100vh;
            position: fixed;
            background: #1e3a8a; /* biru tua elegan */
            color: white;
            padding-top: 20px;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            display: block;
            font-size: 15px;
        }
        .sidebar a:hover {
            background-color: #0f1f4b;
        }
        .content {
            margin-left: 230px;
            padding: 25px;
        }
    </style>
</head>

<body>

    {{-- SIDEBAR --}}
    <div class="sidebar">
        <h4 class="text-center mb-4 fw-bold">🏍️ Sewa Motor</h4>

        <a href="{{ route('backend.beranda') }}">🏠 Beranda</a>
        <a href="{{ route('backend.user.index') }}">👤 User</a>
        <a href="{{ route('backend.data_motor.index') }}">🏍️ Data Motor</a>

        <a href="#"
           onclick="event.preventDefault(); document.getElementById('keluar-app').submit();">
            🚪 Keluar
        </a>

        <form id="keluar-app" action="{{ route('backend.logout') }}" method="POST" class="d-none">
            @csrf
        </form>
    </div>

    {{-- KONTEN --}}
    <div class="content">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')

</body>
</html>
