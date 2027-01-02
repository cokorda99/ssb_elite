@extends('layouts.app') @section('title','Dashboard') @section('heading','Dashboard') @section('content')
<div class="welcome-panel">
    <div><span class="eyebrow">WELCOME BACK</span>
        <h2>ELITE BALI FOOTBALL</h2>
        <p>Ringkasan aktivitas akademi sepak bola Anda.</p>
    </div><i class="fa-regular fa-futbol welcome-ball"></i>
</div>
<div class="row g-3 mt-1">
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon navy"><i class="fa-solid fa-users"></i></div>
            <div class="stat-value">{{ number_format($studentCount) }}</div>
            <div class="stat-label">Siswa Aktif</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon cyan"><i class="fa-solid fa-shield-halved"></i></div>
            <div class="stat-value">{{ number_format($groupCount) }}</div>
            <div class="stat-label">Kelompok Usia</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon green"><i class="fa-solid fa-money-bill-wave"></i></div>
            <div class="stat-value small-value">Rp {{ number_format($paid,0,',','.') }}</div>
            <div class="stat-label">SPP Diterima Bulan Ini</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon orange"><i class="fa-solid fa-clock"></i></div>
            <div class="stat-value">{{ $unpaidCount }}</div>
            <div class="stat-label">Tagihan Belum Lunas</div>
        </div>
    </div>
</div>
<div class="content-card mt-4">
    <div class="section-head">
        <div>
            <h5>Tagihan Terbaru</h5>
            <p>Aktivitas tagihan SPP terbaru</p>
        </div><a href="{{ route('invoices.index') }}" class="btn btn-outline-elite btn-sm">Lihat Semua</a>
    </div>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Siswa</th>
                    <th>Periode</th>
                    <th>Tagihan</th>
                    <th>Dibayar</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>@forelse($recent as $inv)<tr>
                    <td><b>{{ $inv->student->full_name }}</b><small
                            class="d-block text-muted">{{ $inv->student->student_code }}</small></td>
                    <td>{{ str_pad($inv->billing_month,2,'0',STR_PAD_LEFT) }}/{{ $inv->billing_year }}</td>
                    <td>Rp {{ number_format($inv->amount,0,',','.') }}</td>
                    <td>Rp {{ number_format($inv->paid_amount,0,',','.') }}</td>
                    <td><span
                            class="status-pill {{ $inv->remaining_amount<=0?'paid':($inv->paid_amount>0?'partial':'unpaid') }}">{{ $inv->payment_status }}</span>
                    </td>
                </tr>@empty<tr>
                    <td colspan="5" class="text-center text-muted py-4">Belum ada tagihan. Buat tagihan pertama melalui
                        menu Tagihan SPP.</td>
                </tr>@endforelse</tbody>
        </table>
    </div>
</div>@endsection