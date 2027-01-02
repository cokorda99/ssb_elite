<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Login Orang Tua | ELITE BALI FOOTBALL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ secure_asset('css/elite.css') }}" rel="stylesheet">
</head>

<body class="login-body">
    <div class="login-card"><img src="{{ secure_asset('images/elite-logo.webp') }}" alt="Elite Bali Football">
        <div class="text-center mb-4">
            <h3>PORTAL ORANG TUA</h3>
            <p>ELITE BALI FOOTBALL</p>
        </div>@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        <form method="POST" action="{{ route('parent.login.store') }}">@csrf<div class="mb-3"><label
                    class="form-label">ID
                    Siswa</label><input name="student_code" class="form-control form-control-lg"
                    value="{{ old('student_code') }}" placeholder="Contoh: EBF-00001" required autofocus></div>
            <div class="mb-4"><label class="form-label">Password</label><input type="password" name="password"
                    class="form-control form-control-lg" required></div><button class="btn btn-elite w-100 btn-lg">MASUK
                PORTAL <i class="fa-solid fa-arrow-right ms-2"></i></button>
        </form>
        <div class="text-center mt-4"><a href="{{ route('home') }}" class="small text-decoration-none">← Kembali ke
                website</a></div>
        <p class="text-center text-muted mt-3 mb-0" style="letter-spacing:0">Gunakan ID siswa dan password yang
            diberikan oleh admin.</p>
    </div>
</body>

</html>