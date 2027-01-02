@extends('parent.layout') @section('title','Tagihan SPP') @section('heading','Tagihan & Pembayaran SPP')
@section('content')<div class="section-head">
    <div>
        <h4>Tagihan & Pembayaran SPP</h4>
        <p>Upload bukti pembayaran untuk tagihan yang masih memiliki sisa.</p>
    </div>
</div>
<div class="row g-3">
    @forelse($invoices as $invoice)<div class="col-12">
        <div class="content-card">
            <div class="d-flex flex-wrap justify-content-between gap-3">
                <div><span class="eyebrow">TAGIHAN SPP</span>
                    <h5 class="fw-bold mt-1" style="color:#20345f">
                        {{ \Carbon\Carbon::create($invoice->billing_year,$invoice->billing_month,1)->translatedFormat('F Y') }}
                    </h5>
                    <div class="small text-muted">Jatuh tempo: {{ $invoice->due_date->translatedFormat('d F Y') }}</div>
                </div>
                <div class="text-end">
                    <div class="fw-bold fs-5" style="color:#20345f">Rp {{ number_format($invoice->amount,0,',','.') }}
                    </div><span
                        class="status-pill {{ $invoice->remaining_amount<=0?'paid':($invoice->paid_amount?'partial':'unpaid') }}">{{ $invoice->payment_status }}</span>
                </div>
            </div>
            <div class="row mt-3 g-2 small">
                <div class="col-6">Sudah dibayar: <b>Rp {{ number_format($invoice->paid_amount,0,',','.') }}</b></div>
                <div class="col-6 text-end">Sisa tagihan: <b>Rp
                        {{ number_format($invoice->remaining_amount,0,',','.') }}</b></div>
            </div>
            @if($invoice->remaining_amount>0)
            <hr>
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div><b class="small">Bukti pembayaran</b>
                    <div class="small text-muted">JPG, PNG atau PDF maksimal 5 MB.</div>
                    @if($invoice->proof_status==='pending')
                    <span class="badge text-bg-warning mt-1">Menunggu verifikasi admin</span>
                    @elseif($invoice->proof_status==='rejected')
                    <span class="badge text-bg-danger mt-1">Ditolak — silakan upload ulang</span>
                    @elseif($invoice->proof_status==='approved')
                    <span class="badge text-bg-success mt-1">Disetujui</span>
                    @endif
                </div>
                <form method="POST" action="{{ route('parent.invoices.upload',$invoice) }}"
                    enctype="multipart/form-data" class="d-flex flex-wrap gap-2">@csrf<input type="number"
                        name="proof_amount" class="form-control form-control-sm" min="1"
                        max="{{ $invoice->remaining_amount }}" placeholder="Nominal dibayar (Rp)" required
                        style="max-width:170px"><input type="file" name="proof" class="form-control form-control-sm"
                        accept=".jpg,.jpeg,.png,.pdf" required style="max-width:230px"><input name="proof_note"
                        class="form-control form-control-sm" placeholder="Catatan (opsional)"
                        style="max-width:180px"><button class="btn btn-elite btn-sm">Upload Bukti</button></form>
            </div>@if($invoice->proof_path)<div class="small mt-2"><a target="_blank"
                    href="{{ secure_asset('storage/'.$invoice->proof_path) }}">Lihat bukti yang diunggah</a></div>@endif
            @endif
        </div>
    </div>@empty<div class="col-12">
        <div class="content-card text-center text-muted py-5">Belum ada tagihan SPP untuk siswa ini.</div>
    </div>
    @endforelse</div>{{ $invoices->links() }}@endsection