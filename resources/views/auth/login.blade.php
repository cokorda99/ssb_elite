<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Login | ELITE BALI FOOTBALL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ secure_asset('css/elite.css') }}" rel="stylesheet">
</head>

<body class="login-body">
    <div class="login-card"><img src="{{ secure_asset('images/elite-logo.webp') }}" alt="Elite Bali Football">
        <div class="text-center mb-4">
            <h3>ELITE BALI FOOTBALL</h3>
            <p>ACADEMY MANAGEMENT SYSTEM</p>
        </div>@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif<form method="POST"
            action="{{ route('login.store') }}">@csrf<div class="mb-3"><label class="form-label">Email
                    Administrator</label><input type="email" name="email" class="form-control form-control-lg"
                    value="{{ old('email') }}" required autofocus></div>
            <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password"
                    class="form-control form-control-lg" required></div>
            <div class="form-check mb-4"><input class="form-check-input" type="checkbox" name="remember"
                    id="remember"><label class="form-check-label" for="remember">Ingat saya</label></div><button
                class="btn btn-elite w-100 btn-lg">LOGIN <i class="fa-solid fa-arrow-right ms-2"></i></button>
        </form>
        <div class="text-center mt-4"><a href="{{ route('home') }}" class="small text-decoration-none me-3">← Website
                Utama</a><a href="{{ route('parent.login') }}" class="small text-decoration-none">Login Orang Tua</a>
        </div>
    </div>
</body>

</html>