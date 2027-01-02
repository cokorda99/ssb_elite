<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title','Portal Orang Tua') | ELITE BALI FOOTBALL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="{{ secure_asset('css/elite.css') }}" rel="stylesheet">
</head>

<body>
    <div class="app-shell">
        <aside class="sidebar" id="parentSidebar"><a class="brand" href="{{ route('parent.dashboard') }}"><img
                    src="{{ secure_asset('images/elite-logo.webp') }}"><span><b>ELITE BALI FOOTBALL</b><small>PARENT
                        PORTAL</small></span></a>
            <div class="menu-label">PARENT AREA</div><a
                class="side-link {{ request()->routeIs('parent.dashboard')?'active':'' }}"
                href="{{ route('parent.dashboard') }}"><i class="fa fa-house"></i>Dashboard</a><a
                class="side-link {{ request()->routeIs('parent.attendance.*')?'active':'' }}"
                href="{{ route('parent.attendance.index') }}"><i class="fa fa-calendar-check"></i>Absensi</a><a
                class="side-link {{ request()->routeIs('parent.invoices.*')?'active':'' }}"
                href="{{ route('parent.invoices.index') }}"><i class="fa fa-wallet"></i>Tagihan & Pembayaran</a><a
                class="side-link {{ request()->routeIs('parent.password.*')?'active':'' }}"
                href="{{ route('parent.password.edit') }}"><i class="fa fa-key"></i>Ganti Password</a>
            <div class="sidebar-bottom">
                <form method="POST" action="{{ route('parent.logout') }}">@csrf<button class="side-link logout-btn"><i
                            class="fa fa-right-from-bracket"></i>Logout</button></form>
            </div>
        </aside>
        <main class="main-area">
            <header class="topbar"><button class="btn btn-light d-lg-none" id="menuToggle"><i
                        class="fa fa-bars"></i></button>
                <div><span class="topbar-kicker">PARENT PORTAL</span>
                    <h6 class="mb-0">@yield('heading','Dashboard')</h6>
                </div>
                <div class="ms-auto admin-chip"><span
                        class="admin-avatar">{{ strtoupper(substr(\App\Models\Student::find(session('parent_student_id'))->full_name,0,1)) }}</span><span
                        class="d-none d-sm-inline">{{ \App\Models\Student::find(session('parent_student_id'))->parent_name }}</span>
                </div>
            </header>
            <section class="page-content">@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}
                </div>@endif
                @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
                @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
                @yield('content')</section>
            <footer class="footer">© {{ date('Y') }} ELITE BALI FOOTBALL · PARENT PORTAL</footer>
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.getElementById('menuToggle')?.addEventListener('click', () => document.getElementById('parentSidebar')
        .classList.toggle('show'));
    </script>
</body>

</html>