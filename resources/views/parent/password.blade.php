@extends('parent.layout') @section('title','Ganti Password') @section('heading','Ganti Password')
@section('content')<div class="section-head">
    <div>
        <h4>Ganti Password</h4>
        <p>Ubah password awal yang diberikan admin agar akun orang tua lebih aman.</p>
    </div>
</div>
<div class="content-card" style="max-width:620px">
    <form method="POST" action="{{ route('parent.password.update') }}">@csrf @method('PUT')<div class="mb-3"><label
                class="form-label">Password Saat Ini</label><input type="password" name="current_password"
                class="form-control" required></div>
        <div class="mb-3"><label class="form-label">Password Baru</label><input type="password" name="password"
                class="form-control" minlength="8" required><small class="text-muted">Minimal 8 karakter.</small></div>
        <div class="mb-4"><label class="form-label">Konfirmasi Password Baru</label><input type="password"
                name="password_confirmation" class="form-control" minlength="8" required></div><button
            class="btn btn-elite">Simpan Password Baru</button>
    </form>
</div>@endsection