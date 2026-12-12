
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard') - SIPENBA</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --purple: #9673B9;
            --purple-dark: #49365C;
            --purple-medium: #79549E;
            --purple-light: #E9DDF5;
            --background: #F8F5FC;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: var(--background);
            color: var(--purple-dark);
            margin: 0;
        }

        .sidebar {
            width: 255px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: white;
            border-right: 1px solid #E9DDF5;
            display: flex;
            flex-direction: column;
            z-index: 1000;
            overflow-y: auto;
        }

        .brand {
            padding: 25px 20px;
            text-align: center;
            border-bottom: 1px solid #E9DDF5;
        }

        .brand-icon {
            width: 60px;
            height: 60px;
            background: var(--purple-light);
            color: var(--purple-medium);
            border-radius: 18px;
            font-size: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
        }

        .brand h4 {
            font-weight: 700;
            margin: 0;
        }

        .brand small {
            color: #81728E;
        }

        .menu-label {
            font-size: 11px;
            font-weight: 700;
            color: #A397AF;
            padding: 18px 23px 8px;
            letter-spacing: 1px;
        }

        .sidebar .nav-link {
            margin: 3px 13px;
            padding: 12px 15px;
            color: #665472;
            border-radius: 10px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sidebar .nav-link i {
            font-size: 18px;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: var(--purple-light);
            color: var(--purple-medium);
            font-weight: 600;
        }

        .main-content {
            margin-left: 255px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            background: white;
            padding: 18px 28px;
            border-bottom: 1px solid #E9DDF5;
        }

        .content {
            padding: 28px;
            flex: 1;
        }

        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(73,54,92,0.05);
        }

        .btn-purple {
            background: var(--purple-medium);
            color: white;
            border: none;
            border-radius: 9px;
        }

        .btn-purple:hover {
            background: #654287;
            color: white;
        }

        .form-control, .form-select {
            border-color: #DED1EA;
            border-radius: 9px;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--purple);
            box-shadow: 0 0 0 3px rgba(150,115,185,0.12);
        }

        .table thead th {
            background: var(--purple-light);
            color: var(--purple-dark);
            border: none;
        }

        .footer {
            text-align: center;
            padding: 20px;
            color: #94859F;
            font-size: 12px;
        }

        .avatar {
            width: 42px;
            height: 42px;
            background: var(--purple-light);
            color: var(--purple-medium);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 210px;
                transform: translateX(-100%);
                transition: transform .2s;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .content {
                padding: 16px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    
    <aside class="sidebar" id="sidebar">

        <div class="brand">
            <div class="brand-icon">
                <i class="bi bi-mortarboard-fill"></i>
            </div>

            <h4>SIPENBA</h4>
            <small>PAUD Amalia</small>
        </div>

        <div class="menu-label">MENU UTAMA</div>

        
<nav class="nav flex-column">

    <a href="{{ route('dashboard') }}"
       class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">

        <i class="bi bi-grid"></i>
        Dashboard

    </a>

    <div class="menu-label">MASTER DATA</div>

    <a href="{{ route('orang-tua.index') }}"
       class="nav-link {{ request()->routeIs('orang-tua.*') ? 'active' : '' }}">

        <i class="bi bi-people"></i>
        Orang Tua/Wali

    </a>

    <a href="{{ route('calon-siswa.index') }}"
       class="nav-link {{ request()->routeIs('calon-siswa.*') ? 'active' : '' }}">

        <i class="bi bi-person-vcard"></i>
        Calon Siswa

    </a>

    <a href="{{ route('periode.index') }}"
       class="nav-link {{ request()->routeIs('periode.*') ? 'active' : '' }}">

        <i class="bi bi-calendar-event"></i>
        Periode Pendaftaran

    </a>

    <div class="menu-label">PENERIMAAN SISWA</div>

    <a href="{{ route('pendaftaran.index') }}"
       class="nav-link {{ request()->routeIs('pendaftaran.*') ? 'active' : '' }}">

        <i class="bi bi-clipboard-plus"></i>
        Pendaftaran

    </a>

    <a href="{{ route('verifikasi.index') }}"
       class="nav-link {{ request()->routeIs('verifikasi.*') ? 'active' : '' }}">

        <i class="bi bi-clipboard-check"></i>
        Verifikasi

    </a>

    <a href="{{ route('diterima.index') }}"
       class="nav-link {{ request()->routeIs('diterima.*') ? 'active' : '' }}">

        <i class="bi bi-person-check"></i>
        Siswa Diterima

    </a>

    <a href="{{ route('laporan.index') }}"
       class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">

        <i class="bi bi-file-earmark-text"></i>
        Laporan

    </a>

    <div class="menu-label">PENGATURAN</div>

    <a href="{{ route('pengguna.index') }}"
       class="nav-link {{ request()->routeIs('pengguna.*') ? 'active' : '' }}">

        <i class="bi bi-person-gear"></i>
        Data Pengguna

    </a>

</nav>


            <a href="{{ route('dashboard') }}"
               class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid"></i>
                Dashboard
            </a>

            <div class="menu-label">MASTER DATA</div>

           <a href="{{ route('orang-tua.index') }}"
   class="nav-link {{ request()->routeIs('orang-tua.*') ? 'active' : '' }}">

    <i class="bi bi-people"></i>
    Orang Tua/Wali

</a>

            <a href="{{ route('calon-siswa.index') }}"
   class="nav-link {{ request()->routeIs('calon-siswa.*') ? 'active' : '' }}">

    <i class="bi bi-person-vcard"></i>
    Calon Siswa

</a>

            <a href="#" class="nav-link">
                <i class="bi bi-calendar-event"></i>
                Periode Pendaftaran
            </a>

            <div class="menu-label">PENERIMAAN SISWA</div>

            <a href="#" class="nav-link">
                <i class="bi bi-clipboard-plus"></i>
                Pendaftaran
            </a>

            <a href="#" class="nav-link">
                <i class="bi bi-clipboard-check"></i>
                Verifikasi
            </a>

            <a href="#" class="nav-link">
                <i class="bi bi-person-check"></i>
                Siswa Diterima
            </a>

            <a href="#" class="nav-link">
                <i class="bi bi-file-earmark-text"></i>
                Laporan
            </a>

            <div class="menu-label">PENGATURAN</div>

            <a href="#" class="nav-link">
                <i class="bi bi-person-gear"></i>
                Data Pengguna
            </a>

        </nav>

        <div class="mt-auto p-3">

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit"
                        class="btn btn-purple w-100"
                        onclick="return confirm('Apakah Anda yakin ingin keluar?')">

                    <i class="bi bi-box-arrow-right me-2"></i>
                    Logout

                </button>
            </form>

        </div>
    </aside>

    
    <div class="main-content">

        <header class="topbar d-flex justify-content-between align-items-center">

            <div class="d-flex align-items-center gap-3">

                <button class="btn btn-purple d-md-none"
                        type="button"
                        onclick="document.getElementById('sidebar').classList.toggle('show')">
                    <i class="bi bi-list"></i>
                </button>

                <div>
                    <h5 class="fw-bold mb-0">
                        @yield('title', 'Dashboard')
                    </h5>
                    <small class="text-secondary">
                        Sistem Informasi Penerimaan Siswa Baru
                    </small>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2">
                <div class="avatar">
                    <i class="bi bi-person-fill"></i>
                </div>

                <div class="d-none d-sm-block">
                    <div class="fw-semibold small">
                        {{ auth()->user()->name }}
                    </div>
                    <small class="text-secondary">Administrator</small>
                </div>
            </div>

        </header>

        <main class="content">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')

        </main>

        <footer class="footer">
            &copy; {{ date('Y') }} SIPENBA PAUD Amalia
            | Sistem Informasi Penerimaan Siswa Baru
        </footer>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>
</html>
