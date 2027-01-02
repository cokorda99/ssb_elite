@extends('layouts.app') @section('title','Absensi') @section('heading','Absensi Siswa')
@section('content')<div class="section-head">
    <div>
        <h4>Absensi Siswa</h4>
        <p>Input kehadiran latihan. Catatan ini dapat dilihat orang tua melalui portal.</p>
    </div>
</div>
<div class="content-card">
    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-3"><label class="form-label">Tanggal</label><input type="date" name="date"
                value="{{ $date }}" class="form-control"></div>
        <div class="col-md-4"><label class="form-label">Kelompok Usia</label><select name="group" class="form-select">
                <option value="">Semua kelompok</option>@foreach($groups as $g)<option value="{{ $g->id }}"
                    @selected(request('group')==$g->id)>{{ $g->name }}</option>@endforeach
            </select></div>
        <div class="col-md-2 d-flex align-items-end"><button class="btn btn-outline-elite w-100">Tampilkan</button>
        </div>
    </form>
    <form method="POST" action="{{ route('attendance.store') }}">@csrf<input type="hidden" name="attendance_date"
            value="{{ $date }}">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Siswa</th>
                        <th>Kelompok</th>
                        <th>Status Kehadiran</th>
                        <th>Catatan</th>
                    </tr>
                </thead>
                <tbody>@forelse($students as $s)@php($record=$s->attendances->first())<tr>
                        <td><b>{{ $s->full_name }}</b><small class="d-block text-muted">{{ $s->student_code }}</small>
                        </td>
                        <td>{{ $s->ageGroup->name }}</td>
                        <td><select name="records[{{ $s->id }}][status]" class="form-select form-select-sm">
                                <option value="hadir" @selected(($record->status??'hadir')==='hadir')>Hadir</option>
                                <option value="izin" @selected(($record->status??'')==='izin')>Izin</option>
                                <option value="sakit" @selected(($record->status??'')==='sakit')>Sakit</option>
                                <option value="alpa" @selected(($record->status??'')==='alpa')>Alpa</option>
                            </select></td>
                        <td><input name="records[{{ $s->id }}][notes]" class="form-control form-control-sm"
                                value="{{ $record->notes??'' }}" placeholder="Catatan"></td>
                    </tr>@empty<tr>
                        <td colspan="4" class="text-center text-muted">Tidak ada siswa aktif.</td>
                    </tr>@endforelse</tbody>
            </table>
        </div>
        <div class="d-flex justify-content-between align-items-center mt-3">{{ $students->links() }}<button
                class="btn btn-elite">Simpan Absensi</button></div>
    </form>
</div>@endsection