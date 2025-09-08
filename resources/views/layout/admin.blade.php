<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/table.css') }}">
</head>

<body>

    <div class="sidebar" id="sidebar">
        <h4 class="text-white text-center mb-4">Admin Panel</h4>
        <a href="{{ route('admin.dashboard') }}"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        @if (auth()->user()->role == 'super_admin')
            <a href="{{ route('admin.users.index') }}"><i class="fas fa-users"></i> Kelola User</a>
            <a href="{{ route('admin.unit_kerja.index') }}"><i class="fas fa-building"></i> Kelola Unit Kerja</a>
        @endif
        @if (auth()->user()->role == 'admin_bidang')
            <a href="{{ route('admin.layanan.index') }}"><i class="fa-solid fa-mug-hot"></i> Kelola Layanan</a>
            <a href="{{ route('admin.sublayanan.index') }}"><i class="fa-solid fa-mug-hot"></i> Kelola Sub-Layanan</a>
            <a href="{{ route('admin.faq.index') }}"><i class="fa-solid fa-circle-question"></i></i> Kelola FAQ</a>
            <a href="{{ route('admin.masukan.index') }}"><i class="fa-solid fa-inbox"></i></i> Masukan/Saran</a>
        @endif
    </div>
    <div class="main-content" id="mainContent">
        <nav class="navbar navbar-expand-lg navbar-light bg-light mb-4">
            <div class="container-fluid">

                <button class="btn btn-light" type="button" id="sidebarToggle">
                    <i class="fas fa-bars"></i>
                </button>

                <div class="ms-auto">
                    <div class="dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>

        <main class="p-3">
            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Menunggu sampai seluruh dokumen HTML selesai dimuat
        document.addEventListener('DOMContentLoaded', function () {
            // Ambil elemen yang kita butuhkan
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('mainContent');
            const sidebarToggle = document.getElementById('sidebarToggle');

            // Pastikan semua elemen ada sebelum menambahkan event listener
            if (sidebar && mainContent && sidebarToggle) {

                // Tambahkan event listener untuk klik pada tombol hamburger
                sidebarToggle.addEventListener('click', function () {
                    // Toggle (tambah/hapus) kelas 'collapsed' pada sidebar
                    sidebar.classList.toggle('collapsed');

                    // Toggle (tambah/hapus) kelas 'expanded' pada konten utama
                    mainContent.classList.toggle('expanded');
                });
            }
        });
    </script>
    @stack('scripts')
</body>

</html>