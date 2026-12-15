<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'My Laundry')</title>

    <!-- Font Awesome -->
    <link rel="stylesheet"
        href="{{ asset('adminlte/plugins/fontawesome-free/css/all.min.css') }}">

    <!-- AdminLTE CSS -->
    <link rel="stylesheet"
        href="{{ asset('adminlte/dist/css/adminlte.min.css') }}">

    <!-- Visitor Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/visit.css') }}">
</head>

<body class="hold-transition sidebar-mini layout-fixed visit-theme">

    <div class="wrapper">

        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand navbar-white navbar-light">

            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                        <i class="fas fa-bars"></i>
                    </a>
                </li>
            </ul>

            <div class="navbar-page-title" id="navbar-page-title">
                @yield('page-title', 'Beranda')
            </div>

            <ul class="navbar-nav ml-auto align-items-center">

                @if(session('login') && session('role') === 'Pengunjung')

                <li class="nav-item mr-3">
                    <span class="nav-link visitor-greeting">
                        <i class="fas fa-user-circle mr-1"></i>
                        Halo, {{ session('nama') }}
                    </span>
                </li>

                <li class="nav-item">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-logout">
                            <i class="fas fa-sign-out-alt mr-1"></i>
                            Logout
                        </button>
                    </form>
                </li>

                @else

                <li class="nav-item">
                    <a href="{{ route('login') }}" class="nav-link">
                        Login
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('register') }}" class="btn btn-register">
                        Daftar
                    </a>
                </li>

                @endif

            </ul>
        </nav>

        <!-- Sidebar -->
        <aside class="main-sidebar sidebar-dark-primary elevation-4">

            <!-- Brand -->
            <a href="{{ route('home') }}" class="brand-link">
                <span class="brand-icon">
                    <i class="fas fa-soap"></i>
                </span>

                <span class="brand-text">
                    My Laundry
                    <small>Clean & Fresh Service</small>
                </span>
            </a>

            <div class="sidebar">

                <!-- Informasi Pengguna -->
                <div class="user-panel mt-3 pb-3 mb-3 d-flex">

                    <div class="image">
                        <i class="fas fa-user-circle fa-2x"></i>
                    </div>

                    <div class="info">
                        <a href="{{ session('role') === 'Pengunjung' ? route('member.profile') : route('login') }}"
                            class="d-block">
                            {{ session('nama') ?? 'Pengunjung' }}
                        </a>

                        <span class="user-role">
                            {{ session('role') ?? 'Guest' }}
                        </span>
                    </div>

                </div>

                <!-- Sidebar Menu -->
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column"
                        data-widget="treeview"
                        role="menu">

                        <li class="nav-header">MENU UTAMA</li>

                        <li class="nav-item">
                            <a href="{{ route('home') }}"
                                class="nav-link menu-beranda {{ request()->routeIs('home') && !request()->is('home#paket') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-home"></i>
                                <p>Beranda</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('home') }}#paket" class="nav-link menu-paket">
                                <i class="nav-icon fas fa-box"></i>
                                <p>Paket Laundry</p>
                            </a>
                        </li>

                        @if(session('login') && session('role') === 'Pengunjung')

                        <li class="nav-header">AKUN SAYA</li>

                        <li class="nav-item">
                            <a href="{{ route('member.profile') }}"
                                class="nav-link {{ request()->routeIs('member.profile') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-id-card"></i>
                                <p>Profil Member</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('cart.index') }}"
                                class="nav-link {{ request()->routeIs('cart.index') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-shopping-cart"></i>
                                <p>Keranjang</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('riwayat.index') }}"
                                class="nav-link {{ request()->routeIs('riwayat.index') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-receipt"></i>
                                <p>Riwayat Pesanan</p>
                            </a>
                        </li>

                        @endif

                    </ul>
                </nav>

                <!-- Sidebar Information -->
                <div class="sidebar-information">
                    <i class="fas fa-heart"></i>
                    <p>thank you for trusting us with your clothes.</p>
                </div>

            </div>
        </aside>

        <!-- Content Wrapper -->
        <div class="content-wrapper">

            <!-- Content Header -->
            <section class="content-header">
                <div class="container-fluid">
                    <div class="page-heading">
                        <div>
                            <span class="page-eyebrow">MY LAUNDRY</span>
                            <h1>@yield('page-title', 'Beranda')</h1>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Main Content -->
            <section class="content">
                <div class="container-fluid">
                    @yield('content')
                </div>
            </section>

        </div>

        <!-- Footer -->
        <footer class="main-footer text-sm">
    
            <span>Clean clothes, happy days.</span>
        </footer>

    </div>

    <!-- jQuery -->
    <script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script>

    <!-- Bootstrap -->
    <script src="{{ asset('adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- AdminLTE -->
    <script src="{{ asset('adminlte/dist/js/adminlte.min.js') }}"></script>

    <script>
        function updatePageTitle() {
            const isPaket = window.location.hash === '#paket';
            const title = isPaket ? 'Paket Laundry' : 'Beranda';

            document.getElementById('navbar-page-title').textContent = title;

            document.querySelector('.menu-beranda').classList.toggle('active', !isPaket);
            document.querySelector('.menu-paket').classList.toggle('active', isPaket);
        }

        document.addEventListener('DOMContentLoaded', updatePageTitle);
        window.addEventListener('hashchange', updatePageTitle);
    </script>

    @stack('scripts')

</body>

</html>