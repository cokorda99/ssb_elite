@extends('layouts.app')
@section('title','Data Siswa') @section('heading','Data Siswa')
@section('content')
<div class="section-head">
    <div>
        <h4>Data Siswa</h4>
        <p>Profil pemain, dokumen identitas, kelompok latihan, SPP individual, dan akun orang tua.</p>
    </div><a href="{{ route('siswa.create') }}" class="btn btn-elite"><i class="fa fa-plus me-2"></i>Tambah Siswa</a>
</div>
<div class="content-card">
    <form class="row g-2 mb-3">
        <div class="col-md-5"><input name="search" value="{{ request('search') }}" class="form-control"
                placeholder="Cari nama atau ID siswa..."></div>
        <div class="col-md-4"><select name="group" class="form-select">
                <option value="">Semua kelompok</option>@foreach($groups as $g)<option value="{{ $g->id }}"
                    @selected(request('group')==$g->id)>{{ $g->name }}</option>@endforeach
            </select></div>
        <div class="col-md-3"><button class="btn btn-outline-elite w-100">Filter</button></div>
    </form>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Siswa</th>
                    <th>Kelompok</th>
                    <th>SPP/Bulan</th>
                    <th>Dokumen</th>
                    <th>Orang Tua/WA</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $s)<tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">@if($s->photo_path)<img
                                src="{{ secure_asset('storage/'.$s->photo_path) }}" width="42" height="42"
                                style="object-fit:cover;border-radius:50%">@else<div class="admin-avatar">
                                {{ strtoupper(substr($s->full_name,0,1)) }}</div>@endif<div>
                                <b>{{ $s->full_name }}</b><small
                                    class="d-block text-muted">{{ $s->student_code }}</small></div>
                        </div>
                    </td>
                    <td><span class="group-tag">{{ $s->ageGroup->name }}</span></td>
                    <td class="fw-semibold">Rp {{ number_format($s->monthly_spp,0,',','.') }}</td>
                    <td><small>KIA: {{ $s->kia_number ?: '-' }}<br>Akta:
                            {{ $s->birth_certificate_number ?: '-' }}</small></td>
                    <td>{{ $s->parent_name }}<small class="d-block text-muted">{{ $s->parent_whatsapp }}</small></td>
                    <td><span
                            class="status-pill {{ $s->status==='aktif'?'paid':'unpaid' }}">{{ ucfirst($s->status) }}</span>
                    </td>
                    <td class="text-end text-nowrap"><a class="btn btn-sm btn-light"
                            href="{{ route('siswa.edit',$s) }}"><i class="fa fa-pen"></i></a>
                        <form class="d-inline" method="POST" action="{{ route('siswa.destroy',$s) }}"
                            onsubmit="return confirm('Hapus/nonaktifkan siswa ini?')">@csrf @method('DELETE')<button
                                class="btn btn-sm btn-light text-danger"><i class="fa fa-trash"></i></button></form>
                    </td>
                </tr>@empty<tr>
                    <td colspan="7" class="text-center py-4">Belum ada data siswa.</td>
                </tr>@endforelse
            </tbody>
        </table>
    </div>{{ $students->links() }}
</div>
@endsection