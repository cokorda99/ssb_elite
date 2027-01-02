@extends('parent.layout') @section('title','Absensi') @section('heading','Riwayat Absensi')
@section('content')<div class="section-head">
    <div>
        <h4>Riwayat Absensi</h4>
        <p>Catatan kehadiran latihan {{ \App\Models\Student::find(session('parent_student_id'))->full_name }}.</p>
    </div>
</div>
<div class="content-card">
    <form class="row g-2 mb-3">
        <div class="col-5 col-md-3"><select name="month" class="form-select">
                <option value="">Semua bulan</option>@for($m=1;$m<=12;$m++)<option value="{{ $m }}"
                    @selected(request('month')==$m)>{{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                    </option>@endfor
            </select></div>
        <div class="col-4 col-md-2"><input type="number" name="year" class="form-control"
                value="{{ request('year',now()->year) }}"></div>
        <div class="col-3 col-md-2"><button class="btn btn-outline-elite w-100">Filter</button></div>
    </form>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Catatan</th>
                </tr>
            </thead>
            <tbody>@forelse($attendances as $a)<tr>
                    <td>{{ $a->attendance_date->translatedFormat('d F Y') }}</td>
                    <td><span
                            class="status-pill {{ $a->status==='hadir'?'paid':($a->status==='alpa'?'unpaid':'partial') }}">{{ ucfirst($a->status) }}</span>
                    </td>
                    <td>{{ $a->notes ?: '-' }}</td>
                </tr>@empty<tr>
                    <td colspan="3" class="text-center text-muted">Belum ada data absensi.</td>
                </tr>@endforelse</tbody>
        </table>
    </div>{{ $attendances->links() }}
</div>@endsection