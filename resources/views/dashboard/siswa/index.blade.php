<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Siswa - Dashboard</title>

    {{-- CSS --}}
    <link rel="stylesheet" href="{{ asset('assets/global.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/dashboard.css') }}">

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Fontawesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>

<body>
    <div class="wrapper">
        <aside id="sidebar">
            <div class="d-flex">
                <div class="sidebar-logo">
                    <a href="#">SKOMPIN</a>
                </div>
            </div>
            <ul class="sidebar-nav">
                <li class="sidebar-item">
                    <a href="#" class="sidebar-link">
                        <i class="fas fa-house"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="#" class="sidebar-link has-dropdown collapsed" data-bs-toggle="collapse" data-bs-target="#peminjaman" aria-expanded="true" aria-controls="peminjaman">
                        <i class="fas fa-box"></i>
                        <span>Peminjaman</span>
                    </a>
                    <ul id="peminjaman" class="sidebar-dropdown list-unstyled collapse" data-bs-parent="#sidebar">
                        <li class="sidebar-item">
                            <a href="#" class="sidebar-link">Peminjaman Hari Ini</a>
                        </li>
                        <li class="sidebar-item">
                            <a href="#" class="sidebar-link">Riwayat Peminjaman</a>
                        </li>
                    </ul>
                </li>
                <li class="sidebar-item">
                    <a href="#" class="sidebar-link">
                        <i class="fas fa-user"></i>
                        <span>Profil</span>
                    </a>
                </li>
                <hr class="border-light m-4">
                <li class="sidebar-item mt-2">
                    <a href="#" class="sidebar-link">
                        <i class="fas fa-right-from-bracket"></i>
                        <span>Keluar</span>
                    </a>
                </li>
            </ul>
        </aside>
        <div class="main p-3">
            <h1 class="text-center">Isi Konten</h1>
        </div>
    </div>
</body>

</html>
