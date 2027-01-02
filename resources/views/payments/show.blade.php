@extends('layouts.app') @section('title','Detail Pembayaran') @section('heading','Detail Pembayaran')
@section('content')
<div class="section-head">
    <div>
        <h4>{{ $invoice->student->full_name }}</h4>
        <p>{{ $invoice->student->student_code }} · {{ $invoice->student->ageGroup->name }} · Periode
            {{ str_pad($invoice->billing_month,2,'0',STR_PAD_LEFT) }}/{{ $invoice->billing_year }}</p>
    </div><a href="{{ route('payments.index') }}" class="btn btn-light">Kembali</a>
</div>
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-label">Total Tagihan</div>
            <div class="stat-value small-value">Rp {{ number_format($invoice->amount,0,',','.') }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-label">Sudah Dibayar</div>
            <div class="stat-value small-value">Rp {{ number_format($invoice->paid_amount,0,',','.') }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-label">Sisa Tagihan</div>
            <div class="stat-value small-value">Rp {{ number_format($invoice->remaining_amount,0,',','.') }}</div>
        </div>
    </div>
</div>
@if($invoice->proof_path)<div class="content-card mb-4">
    <div class="section-head">
        <div>
            <h5>Bukti Pembayaran dari Orang Tua</h5>
            <p>Diunggah {{ optional($invoice->proof_uploaded_at)->format('d/m/Y H:i') }} · Nominal: Rp
                {{ number_format($invoice->proof_amount,0,',','.') }} · Status: {{ ucfirst($invoice->proof_status) }}
            </p>
        </div><a href="{{ secure_asset('storage/'.$invoice->proof_path) }}" target="_blank"
            class="btn btn-outline-elite btn-sm">Buka Bukti</a>
    </div>
    @if(in_array(strtolower(pathinfo($invoice->proof_path,PATHINFO_EXTENSION)),['jpg','jpeg','png']))<img
        src="{{ secure_asset('storage/'.$invoice->proof_path) }}" class="img-fluid rounded"
        style="max-height:360px">
    @endif
    @if($invoice->proof_status==='pending')
    <form method="POST"
    action="{{ route('payments.verify-proof',$invoice) }}" class="mt-3">@csrf<div class="mb-2"><label
            class="form-label">Catatan verifikasi</label><input name="proof_note" class="form-control"
            placeholder="Catatan untuk orang tua"></div>
    <div class="d-flex gap-2"><button name="decision" value="approved" class="btn btn-success"
            onclick="return confirm('Setujui bukti dan catat nominal pembayaran yang diunggah sebagai transfer?')">Setujui
            & Catat Pembayaran</button><button name="decision" value="rejected" class="btn btn-outline-danger">Tolak
            Bukti</button></div>
    </form>
    @endif
    </div>
@endif
<div class="row g-3">
    <div class="col-lg-5">
        <div class="content-card">
            <h5 class="mb-3">Catat Pembayaran Manual</h5>@if($invoice->remaining_amount>0)<form method="POST"
                action="{{ route('payments.store',$invoice) }}">@csrf<div class="mb-3"><label class="form-label">Nominal
                        Pembayaran *</label><input type="number" name="amount" class="form-control" min="1"
                        max="{{ $invoice->remaining_amount }}" value="{{ old('amount',$invoice->remaining_amount) }}"
                        required></div>
                <div class="mb-3"><label class="form-label">Tanggal Pembayaran *</label><input type="date"
                        name="payment_date" class="form-control" value="{{ now()->format('Y-m-d') }}" required></div>
                <div class="mb-3"><label class="form-label">Metode *</label><select name="method" class="form-select">
                        <option value="tunai">Tunai</option>
                        <option value="transfer">Transfer</option>
                    </select></div>
                <div class="mb-3"><label class="form-label">Referensi / No. Transaksi</label><input name="reference"
                        class="form-control"></div>
                <div class="mb-3"><label class="form-label">Catatan</label><textarea name="notes" class="form-control"
                        rows="2"></textarea></div><button class="btn btn-elite w-100">Simpan Pembayaran</button>
            </form>@else<div class="alert alert-success mb-0">Tagihan ini sudah lunas.</div>@endif
        </div>
    </div>
    <div class="col-lg-7">
        <div class="content-card">
            <h5 class="mb-3">Riwayat Pembayaran</h5>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Metode</th>
                            <th>Nominal</th>
                            <th>Referensi</th>
                        </tr>
                    </thead>
                    <tbody>@forelse($invoice->payments as $p)<tr>
                            <td>{{ $p->payment_date->format('d/m/Y') }}</td>
                            <td>{{ ucfirst($p->method) }}</td>
                            <td>Rp {{ number_format($p->amount,0,',','.') }}</td>
                            <td>{{ $p->reference??'-' }}</td>
                        </tr>@empty<tr>
                            <td colspan="4" class="text-muted text-center">Belum ada pembayaran.</td>
                        </tr>@endforelse</tbody>
                </table>
            </div>
        </div>
    </div>
</div>@endsection