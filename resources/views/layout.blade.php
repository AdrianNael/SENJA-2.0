<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SENJA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet" />

    <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    </link>
    <link href="https://cdn.datatables.net/2.2.2/css/dataTables.bootstrap5.css" rel="stylesheet">
    </link>
</head>

<body class="sb-nav-fixed bg-light">
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <!-- Navbar Brand-->
        <a class="navbar-brand ps-3" href="{{ route('senja.index') }}"><img
                src="{{ asset('img/SENJA 2.O_white_edit.png') }}" height="50" /></a>
        <!-- Sidebar Toggle-->
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i
                class="fas fa-bars"></i></button>
        <!-- Navbar-->
        <ul class="navbar-nav ms-auto me-0 me-md-3 my-2 my-md-0">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button"
                    data-bs-toggle="dropdown" aria-expanded="false"><i class="fas fa-user fa-fw"></i>
                    {{ session('role') }} </a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                    <li><a class="dropdown-item" href="#!">Settings</a></li>
                    <li><a class="dropdown-item" href="#!">Activity Log</a></li>
                    <li>
                        <hr class="dropdown-divider" />
                    </li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" class="dropdown-item"
                                onclick="return confirm('Logout sekarang?')">Logout</button>
                        </form>
                    </li>
                </ul>
            </li>
        </ul>
    </nav>
    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <div class="sb-sidenav-menu-heading">M E N U</div>
                        <a class="nav-link" href="{{ route('senja.index') }}">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-book"></i></div>
                            Daftar Kerja Sama
                        </a>
                        <a class="nav-link" href={{ route('requestKerjasama') }}>
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-file"></i></div>
                            Request Kerja Sama
                        </a>
                        <a class="nav-link" href="{{ route('dashboard') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                            Dashboard
                        </a>
                        <a class="nav-link" href="{{ route('informasi') }}">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-circle-info"></i></div>
                            Info
                        </a>

                        <button class="nav-link collapsed dropdown-toggle" type="button" data-bs-toggle="collapse"
                            data-bs-target="#flush-collapse" aria-expanded="false" aria-controls="flush-collapse">
                            Manage Data
                        </button>
                        <div id="flush-collapse" class="accordion-collapse collapse" aria-labelledby="flush-heading"
                            data-bs-parent="#accordionFlushExample">
                            <div class="accordion-body">
                                <a class="nav-link" href="{{ route('event.index') }}">
                                    Event Kalender
                                </a>
                                <a class="nav-link" href="{{ route('form.index') }}">
                                    Template/Pedoman
                                </a>
                                <a class="nav-link" href="{{ route('lingkupKerja.index') }}">
                                    Lingkup Kerja
                                </a>
                                <a class="nav-link" href="{{ route('tipeKerjasama.index') }}">
                                    Tipe Kerja Sama
                                </a>
                                <a class="nav-link" href="{{ route('mitra.index') }}">
                                    Mitra
                                </a>
                                <a class="nav-link" href="{{ route('jenisMitra.index') }}">
                                    Jenis Mitra
                                </a>
                            </div>
                        </div>

                        {{-- <a class="nav-link" href="{{ route('switch') }}">
                            Switch
                        </a> --}}
                    </div>
                </div>
            </nav>
        </div>
        <div id="layoutSidenav_content">
            <main>

                @yield('content')

            </main>
            <footer class="py-4 bg-light mt-auto">
            </footer>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"
        crossorigin="anonymous"></script>
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <script src="/js/scripts.js"></script>

</body>

</html>
