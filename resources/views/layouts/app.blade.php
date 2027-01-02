<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title','Dashboard') | ELITE BALI FOOTBALL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/elite.css') }}" rel="stylesheet">
</head>

<body>
    <div class="app-shell">
        <aside class="sidebar" id="sidebar"><a class="brand" href="{{ route('dashboard') }}"><img
                    src="{{ asset('images/elite-logo.webp') }}" alt="Elite Bali Football"><span><b>ELITE
                        BALI</b><small>FOOTBALL ACADEMY</small></span></a>
            <div class="menu-label">MAIN MENU</div><a
                class="side-link {{ request()->routeIs('dashboard')?'active':'' }}" href="{{ route('dashboard') }}"><i
                    class="fa-solid fa-gauge-high"></i>Dashboard</a><a
                class="side-link {{ request()->routeIs('siswa.*')?'active':'' }}" href="{{ route('siswa.index') }}"><i
                    class="fa-solid fa-users"></i>Data Siswa</a><a
                class="side-link {{ request()->routeIs('kelompok-usia.*')?'active':'' }}"
                href="{{ route('kelompok-usia.index') }}"><i class="fa-solid fa-shield-halved"></i>Kelompok Usia</a><a
                class="side-link {{ request()->routeIs('invoices.*')?'active':'' }}"
                href="{{ route('invoices.index') }}"><i class="fa-solid fa-file-invoice"></i>Tagihan SPP</a><a
                class="side-link {{ request()->routeIs('payments.*')?'active':'' }}"
                href="{{ route('payments.index') }}"><i class="fa-solid fa-wallet"></i>Pembayaran</a><a
                class="side-link {{ request()->routeIs('attendance.*')?'active':'' }}"
                href="{{ route('attendance.index') }}"><i class="fa-solid fa-clipboard-check"></i>Absensi</a><a
                class="side-link {{ request()->routeIs('tournaments.*')?'active':'' }}"
                href="{{ route('tournaments.index') }}"><i class="fa-solid fa-trophy"></i>Turnamen</a><a
                class="side-link {{ request()->routeIs('reports.*')?'active':'' }}"
                href="{{ route('reports.index') }}"><i class="fa-solid fa-chart-column"></i>Laporan</a>
            <div class="sidebar-bottom">
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="side-link logout-btn"><i
                            class="fa-solid fa-right-from-bracket"></i>Logout</button></form>
            </div>
        </aside>
        <main class="main-area">
            <header class="topbar"><button class="btn btn-light d-lg-none" id="menuToggle"><i
                        class="fa-solid fa-bars"></i></button>
                <div><span class="topbar-kicker">ACADEMY MANAGEMENT SYSTEM</span>
                    <h6 class="mb-0">@yield('heading','Dashboard')</h6>
                </div>
                <div class="ms-auto admin-chip"><span
                        class="admin-avatar">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</span><span
                        class="d-none d-sm-inline">{{ auth()->user()->name }}</span></div>
            </header>
            <section class="page-content">@if($errors->any())<div
                    class="alert alert-danger alert-dismissible fade show">
                    <ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul><button
                        class="btn-close" data-bs-dismiss="alert"></button>
                </div>@endif @if(session('success'))<div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif
                @if(session('error'))<div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif
                @yield('content')</section>
            <footer class="footer">© {{ date('Y') }} ELITE BALI FOOTBALL · ACADEMY MANAGEMENT</footer>
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.getElementById('menuToggle')?.addEventListener('click', () => document.getElementById('sidebar').classList
        .toggle('show'));
    </script>@stack('scripts')
</body>

</html>