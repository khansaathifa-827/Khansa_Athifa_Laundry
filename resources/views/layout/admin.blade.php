<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Laundry Management')</title>

    <!-- Font Awesome -->
    <link rel="stylesheet"
        href="{{ asset('adminlte/plugins/fontawesome-free/css/all.min.css') }}">

    <!-- AdminLTE CSS -->
    <link rel="stylesheet"
        href="{{ asset('adminlte/dist/css/adminlte.min.css') }}">
</head>

<body class="hold-transition sidebar-mini layout-fixed">

    <div class="wrapper">

        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand navbar-white navbar-light">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#">
                        <i class="fas fa-bars"></i>
                    </a>
                </li>
            </ul>

            <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    <span class="nav-link">Laundry Management</span>
                </li>

                <li class="nav-item">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-logout">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </nav>

        <!-- Sidebar -->
        <aside class="main-sidebar sidebar-dark-primary elevation-4">

            <a href="{{ route('admin.dashboard') }}" class="brand-link">
                <span class="brand-text font-weight-light ml-3">
                    Laundry App
                </span>
            </a>

            <div class="sidebar">


                <!-- Sidebar Menu -->
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column"
                        data-widget="treeview"
                        role="menu">

                        <li class="nav-item">
                            <a href="{{ route('admin.dashboard') }}" class="nav-link">
                                <i class="nav-icon fas fa-tachometer-alt"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>

                        @if (session('role') === 'Admin')

                        <li class="nav-header">MASTER DATA</li>

                        <li class="nav-item">
                            <a href="{{ route('admin.outlet.index') }}" class="nav-link">
                                <i class="nav-icon fas fa-store"></i>
                                <p>Data Outlet</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.pengguna.index') }}" class="nav-link">
                                <i class="nav-icon fas fa-users"></i>
                                <p>Data Pengelola</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('admin.paket.index') }}" class="nav-link">
                                <i class="nav-icon fas fa-box"></i>
                                <p>Data Paket</p>
                            </a>
                        </li>

                        @endif

                        @if (in_array(session('role'), ['Admin', 'Kasir', 'Owner']))

                        <li class="nav-header">PELANGGAN</li>

                        <li class="nav-item">
                            <a href="{{ route('admin.member.index') }}" class="nav-link">
                                <i class="nav-icon fas fa-user-friends"></i>
                                <p>Data Member</p>
                            </a>
                        </li>

                        <li class="nav-header">TRANSAKSI</li>

                        <li class="nav-item">
                            <a href="{{ route('admin.transaksi.index') }}" class="nav-link">
                                <i class="nav-icon fas fa-shopping-cart"></i>
                                <p>Data Transaksi</p>
                            </a>
                        </li>

                        @endif

                        @if (in_array(session('role'), ['Admin', 'Owner']))

                        <li class="nav-header">LAPORAN</li>

                        <li class="nav-item">
                            <a href="{{ route('admin.laporan.index') }}" class="nav-link">
                                <i class="nav-icon fas fa-chart-line"></i>
                                <p>Laporan Pendapatan</p>
                            </a>
                        </li>

                        @endif

                    </ul>
                </nav>

            </div>
        </aside>

        <!-- Content Wrapper -->
        <div class="content-wrapper">

            <!-- Content Header -->
            <section class="content-header">
                <div class="container-fluid">
                    <h1>@yield('page-title', 'Dashboard')</h1>
                </div>
            </section>

            <!-- Main Content -->
            <section class="content">
                <div class="container-fluid">
                    @yield('content')
                </div>
            </section>

        </div>
    </div>

    <!-- jQuery -->
    <script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script>

    <!-- Bootstrap -->
    <script src="{{ asset('adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- AdminLTE -->
    <script src="{{ asset('adminlte/dist/js/adminlte.min.js') }}"></script>

    <!-- AdminLTE CSS -->
    <link rel="stylesheet" href="{{ asset('adminlte/dist/css/adminlte.min.css') }}">

    <!-- Custom CSS My Laundry -->
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">

    @stack('scripts')

</body>

</html>