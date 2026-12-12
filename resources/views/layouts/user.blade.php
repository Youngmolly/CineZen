<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - CineZen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f4f5f7; }
        /* Navbar Gelap */
        .navbar-cinezen { background: #1a1a2e; padding: 12px 0; }
        .navbar-cinezen .navbar-brand { font-size: 1.4rem; font-weight: 700; color: #fff; }
        .navbar-cinezen .navbar-brand span { color: #f5c518; }
        /* Link di navbar */
        .nav-link-cinezen { color: #fff; text-decoration: none; transition: 0.2s; }
        .nav-link-cinezen:hover { color: #f5c518; }
        /* Card Film */
        .card-film { border: none; border-radius: 8px; overflow: hidden; }
        .poster { height: auto; width: 100%; object-fit: contain; background-color: #1a1a2e; }
        footer { background: #1a1a2e; color: #aaa; padding: 16px 0; margin-top: 40px; }
        /* Mode Gelap */
        body.dark-mode { background-color: #121212; color: #e0e0e0; }
        body.dark-mode .card { background-color: #1e1e1e; color: #e0e0e0; border-color: #333; }
        body.dark-mode .card-footer { background-color: #1e1e1e !important; }
        body.dark-mode .text-muted { color: #a0a0a0 !important; }
        body.dark-mode .table { color: #e0e0e0; }
        body.dark-mode .table-dark { background-color: #000; }
        /* footer */
        html, body {
            height: 100%;
        }
        body {
            display: flex;
            flex-direction: column;
        }
        .container.pb-5 {
            flex: 1;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-cinezen mb-4 shadow-sm">
        <div class="container">
            <!-- Logo -->
            <a class="navbar-brand" href="{{ url('/') }}">
                <img src="{{ asset('images/cinezen-logo.png') }}" alt="CineZen" style="height: 35px;">
            </a>
            
            <!-- Menu Kanan -->
            <div class="d-flex align-items-center gap-3">
                @auth
                                        <a href="{{ route('history.index') }}" class="nav-link-cinezen d-none d-md-block">
                                            <i class="bi bi-clock-history"></i> Riwayat
                                        </a>
                                        <a href="{{ route('cart.index') }}" class="nav-link-cinezen">
                                            <i class="bi bi-cart3"></i> Keranjang
                                        </a>

                                        <!-- Tombol Profil Kuning + Foto -->
                                        <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-warning fw-bold text-dark d-flex align-items-center gap-2">
                                            @if(Auth::user()->avatar)
                                                <img src="{{ asset('storage/' . Auth::user()->avatar) }}" alt="Profile" style="width: 24px; height: 24px; border-radius: 50%; object-fit: cover;">
                                            @else
                                                <div class="bg-dark text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 24px; height: 24px; font-size: 12px;">
                                                    {{ strtoupper(substr(Auth::user()->username, 0, 1)) }}
                                                </div>
                                            @endif
                                            {{ Auth::user()->username }}
                                        </a>

                                        <!-- Tombol Logout Merah -->
                                        <form action="{{ route('logout') }}" method="POST" class="d-inline m-0">
                                            @csrf
                                            <button class="btn btn-sm btn-danger">Logout</button>
                                        </form>
                                        <button onclick="toggleDarkMode()" class="btn btn-sm btn-outline-light">
                                            <i class="bi bi-moon-stars"></i>
                                        </button>
                @else
                    <a href="{{ route('login') }}" class="btn btn-sm btn-success">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-sm btn-warning">Daftar</a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="container pb-5">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @yield('content')
    </div>

    <footer class="text-center">
        <div class="container">
            <small>&copy; {{ date('Y') }} CineZen. Sewa film favoritmu, kapan saja.</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // Cek memori saat halaman dimuat
    if (localStorage.getItem('theme') === 'dark') {
        document.body.classList.add('dark-mode');
    }

    function toggleDarkMode() {
        document.body.classList.toggle('dark-mode');
        // Simpan pilihan ke memori browser
        if (document.body.classList.contains('dark-mode')) {
            localStorage.setItem('theme', 'dark');
        } else {
            localStorage.setItem('theme', 'light');
        }
    }
</script>
</body>
</html>