<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventaris TEFA - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet"/>


    <style>
        .btn.text-danger:hover {
    background-color: rgba(220, 53, 69, 0.1) !important;
    color: #ef4444 !important;
}
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        }
        .sidebar {
            width: 260px;
            min-width: 260px;
            background-color: #1e2640;
            min-height: 100vh;
            transition: all 0.3s;
        }
        .sidebar .nav-link {
            color: #b4c6fc;
            padding: 12px 20px;
            border-radius: 10px;
            margin-bottom: 5px;
            font-size: 14px;
            font-weight: 500;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            color: #ffffff;
            background-color: #2a365c;
        }
        .sidebar .nav-link.active {
            background-color: #3b82f6 !important;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.2);
        }
        .main-content {
            flex-grow: 1;
            height: 100vh;
            overflow-y: auto;
        }
        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
        }
    </style>
</head>
<body>

    <div class="d-flex">
        <aside class="sidebar d-none d-md-flex flex-column justify-content-between p-4 text-white">
    <div>
        <div class="d-flex align-items-center gap-3 pb-4 mb-4 border-bottom border-secondary border-opacity-25">
            <div class="bg-primary rounded-3 d-flex align-items-center justify-content-center text-white" style="width: 36px; height: 36px; font-weight: 700;">
                T
            </div>
            <div>
                <h6 class="mb-0 text-white fw-bold" style="font-size: 14px;">INVENTARIS TEFA</h6>
                <small class="text-muted" style="font-size: 11px;">PPLG Application</small>
            </div>
        </div>

        <ul class="nav flex-column">
            <li class="nav-item">
                <a href="#" class="nav-link active">
                    <i class="ri-dashboard-2-line me-2 text-lg"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('barang.index') }}" class="nav-link {{ Request::is('barang*') ? 'active' : '' }}">
                     <i class="ri-box-3-line me-2 text-lg"></i> Data Barang
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('peminjaman.index') }}" class="nav-link {{ Request::is('peminjaman*') ? 'active' : '' }}">
                    <i class="ri-exchange-funds-line me-2 text-lg"></i> Peminjaman
                </a>
            </li>
        </ul>
    </div>

    <div class="mt-auto">
        <div class="d-flex align-items-center gap-3 p-3 bg-dark bg-opacity-25 rounded-3 border border-secondary border-opacity-25 mb-3">
            <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center fw-bold text-white" style="width: 36px; height: 36px; font-size: 14px;">
                AD
            </div>
            <div class="text-truncate">
                <p class="mb-0 fw-semibold text-white small lh-1">Admin Utama</p>
                <small class="text-muted" style="font-size: 10px;">Super Administrator</small>
            </div>
        </div>

        <div class="pt-3 border-top border-secondary border-opacity-25">
            <form action="{{ route('logout') }}" method="POST" id="logout-form">
                @csrf
                <button type="submit" class="btn text-danger text-start w-100 d-flex align-items-center gap-2 px-3 py-2 rounded-3 hover-danger border-0 bg-transparent" style="font-size: 14px; font-weight: 500; transition: all 0.2s;">
                    <i class="ri-logout-box-r-line fs-5"></i> Keluar (Logout)
                </button>
            </form>
        </div>
    </div>
</aside>

        <div class="main-content d-flex flex-column bg-light">
            <header class="bg-white border-bottom border-light px-4 py-3 d-flex align-items-center justify-content-between sticky-top z-1">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-light d-md-none"><i class="ri-menu-line"></i></button>
                    <small class="text-muted fw-medium" style="font-size: 12px;">Sistem Inventaris TEFA &bull; v1.0.0</small>
                </div>
                <div>
                    <span class="badge bg-light text-dark border px-3 py-2 rounded-pill font-weight-medium">
                        <i class="ri-calendar-line mr-1 text-primary"></i> {{ date('d M Y') }}
                    </span>
                </div>
            </header>

            <main class="p-4 mx-auto w-100" style="max-width: 1300px;">

                @if(session('success'))
                <div class="alert alert-success border-0 shadow-sm rounded-4 d-flex align-items-start gap-3 p-3 mb-4" role="alert">
                    <i class="ri-checkbox-circle-fill text-success fs-4 lh-1"></i>
                    <div>
                        <strong class="d-block">Berhasil!</strong>
                        <small class="text-secondary">{{ session('success') }}</small>
                    </div>
                </div>
                @endif

                @if(session('error'))
                <div class="alert alert-danger border-0 shadow-sm rounded-4 d-flex align-items-start gap-3 p-3 mb-4" role="alert">
                    <i class="ri-error-warning-fill text-danger fs-4 lh-1"></i>
                    <div>
                        <strong class="d-block">Terjadi Kesalahan!</strong>
                        <small class="text-secondary">{{ session('error') }}</small>
                    </div>
                </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
