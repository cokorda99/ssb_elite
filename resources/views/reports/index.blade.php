@extends('layouts.app') @section('title','Laporan') @section('heading','Laporan SPP') @section('content')
<div class="section-head">
    <div>
        <h4>Laporan SPP</h4>
        <p>Ringkasan tagihan, pembayaran diterima, dan tunggakan per bulan.</p>
    </div>
    <form class="d-flex gap-2"><input type="number" name="year" class="form-control" value="{{ $year }}"><button
            class="btn btn-outline-elite">Tampilkan</button></form>
</div>
<div class="content-card">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Bulan</th>
                    <th>Jumlah Tagihan</th>
                    <th>Total Tagihan</th>
                    <th>Pemasukan</th>
                    <th>Tunggakan</th>
                </tr>
            </thead>
            <tbody>@foreach($rows as $row)<tr>
                    <td><b>{{ $row['month'] }}</b></td>
                    <td>{{ $row['count'] }}</td>
                    <td>Rp {{ number_format($row['billed'],0,',','.') }}</td>
                    <td class="text-success fw-semibold">Rp {{ number_format($row['paid'],0,',','.') }}</td>
                    <td class="text-danger">Rp {{ number_format($row['outstanding'],0,',','.') }}</td>
                </tr>@endforeach</tbody>
        </table>
    </div>
</div>@endsection