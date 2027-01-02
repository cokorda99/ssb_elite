@extends('layouts.app') @section('title','Tagihan SPP') @section('heading','Tagihan SPP') @section('content')
<div class="section-head">
    <div>
        <h4>Tagihan SPP</h4>
        <p>Buat dan pantau tagihan bulanan berdasarkan nominal SPP individual setiap siswa.</p>
    </div>
</div>
<div class="content-card mb-4">
    <h6 class="mb-3">Generate Tagihan Bulanan</h6>
    <form method="POST" action="{{ route('invoices.generate') }}" class="row g-2 align-items-end">@csrf<div
            class="col-md-3"><label class="form-label">Bulan</label><select name="month"
                class="form-select">@for($m=1;$m<=12;$m++)<option value="{{ $m }}" @selected($month==$m)>
                    {{ \Carbon\Carbon::create(null,$m,1)->translatedFormat('F') }}</option>@endfor</select></div>
        <div class="col-md-2"><label class="form-label">Tahun</label><input type="number" name="year"
                class="form-control" value="{{ $year }}"></div>
        <div class="col-md-3"><label class="form-label">Jatuh Tempo</label><input type="date" name="due_date"
                class="form-control" value="{{ now()->endOfMonth()->format('Y-m-d') }}" required></div>
        <div class="col-md-4"><button class="btn btn-elite w-100"><i class="fa fa-wand-magic-sparkles me-2"></i>Generate
                SPP Individual Siswa Aktif</button></div>
    </form>
</div>
<div class="content-card">
    <form class="row g-2 mb-3">
        <div class="col-md-4">
            <select name="month" class="form-select">
                @for($m=1;$m<=12;$m++)
                <option value="{{ $m }}"@selected($month==$m)>{{ \Carbon\Carbon::create(null,$m,1)->translatedFormat('F') }}</option>
                @endfor
            </select>
        </div>
        <div class="col-md-3"><input type="number" name="year" class="form-control" value="{{ $year }}"></div>
        <div class="col-md-2"><button class="btn btn-outline-elite w-100">Tampilkan</button></div>
    </form>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Siswa</th>
                    <th>Periode</th>
                    <th>Tagihan</th>
                    <th>Dibayar</th>
                    <th>Sisa</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>@forelse($invoices as $i)<tr>
                    <td><b>{{ $i->student->full_name }}</b><small
                            class="d-block text-muted">{{ $i->student->ageGroup->name }}</small></td>
                    <td>{{ str_pad($i->billing_month,2,'0',STR_PAD_LEFT) }}/{{ $i->billing_year }}</td>
                    <td>Rp {{ number_format($i->amount,0,',','.') }}</td>
                    <td>Rp {{ number_format($i->paid_amount,0,',','.') }}</td>
                    <td>Rp {{ number_format($i->remaining_amount,0,',','.') }}</td>
                    <td><span
                            class="status-pill {{ $i->remaining_amount<=0?'paid':($i->paid_amount>0?'partial':'unpaid') }}">{{ $i->payment_status }}</span>
                    </td>
                    <td><a class="btn btn-sm btn-outline-elite" href="{{ route('payments.show',$i) }}">Detail</a></td>
                </tr>@empty<tr>
                    <td colspan="7" class="text-center py-4">Belum ada tagihan untuk periode ini.</td>
                </tr>@endforelse</tbody>
        </table>
    </div>{{ $invoices->links() }}
</div>@endsection