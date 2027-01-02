@extends('layouts.app') @section('title','Pembayaran') @section('heading','Pembayaran SPP')
@section('content')
<div class="section-head">
    <div>
        <h4>Pembayaran SPP</h4>
        <p>Kelola transaksi dan verifikasi bukti transfer dari portal orang tua.</p>
    </div>
</div>
<div class="content-card">
    <form class="row g-2 mb-3">
        <div class="col-md-7"><input name="search" value="{{ request('search') }}" class="form-control"
                placeholder="Cari nama atau ID siswa..."></div>
        <div class="col-md-3"><select name="status" class="form-select">
                <option value="">Semua status</option>
                <option value="unpaid" @selected(request('status')==='unpaid' )>Belum ada pembayaran</option>
                <option value="proof" @selected(request('status')==='proof' )>Bukti menunggu verifikasi</option>
            </select></div>
        <div class="col-md-2"><button class="btn btn-outline-elite w-100">Cari</button></div>
    </form>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Siswa</th>
                    <th>Periode</th>
                    <th>Tagihan</th>
                    <th>Terbayar</th>
                    <th>Sisa</th>
                    <th>Status Tagihan</th>
                    <th>Bukti</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($invoices as $i)
                <tr>
                    <td><b>{{ $i->student->full_name }}</b><small class="d-block text-muted">{{ $i->student->student_code }}</small></td>
                    <td>{{ str_pad($i->billing_month,2,'0',STR_PAD_LEFT) }}/{{ $i->billing_year }}</td>
                    <td>Rp {{ number_format($i->amount,0,',','.') }}</td>
                    <td>Rp {{ number_format($i->paid_amount,0,',','.') }}</td>
                    <td>Rp {{ number_format($i->remaining_amount,0,',','.') }}</td>
                    <td><span
                            class="status-pill {{ $i->remaining_amount<=0?'paid':($i->paid_amount>0?'partial':'unpaid') }}">{{ $i->payment_status }}</span>
                    </td>
                    <td>
                        @if($i->proof_status==='pending')
                        <span class="badge text-bg-warning">Menunggu</span>
                        @elseif($i->proof_status==='approved')
                        <span class="badge text-bg-success">Disetujui</span>
                        @elseif($i->proof_status==='rejected')
                        <span class="badge text-bg-danger">Ditolak</span>
                        @else-@endif
                    </td>
                    <td><a class="btn btn-sm btn-outline-elite" href="{{ route('payments.show',$i) }}">Kelola</a></td>
                </tr>@empty
                <tr>
                    <td colspan="8" class="text-center py-4">Tidak ada tagihan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $invoices->links() }}
</div>
@endsection