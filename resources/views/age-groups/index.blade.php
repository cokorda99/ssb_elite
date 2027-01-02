@extends('layouts.app')
@section('title', 'Kelompok Usia')
@section('heading', 'Kelompok Usia')
@section('content')
<div class="section-head">
    <div>
        <h4>Kelompok Usia</h4>
        <p>Atur kelompok latihan siswa. Nominal SPP dikelola secara individual pada data siswa.</p>
    </div><a href="{{ route('kelompok-usia.create') }}" class="btn btn-elite"><i class="fa fa-plus me-2"></i>Tambah
        Kelompok</a>
</div>
<div class="content-card">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Nama Kelompok</th>
                    <th>Rentang Usia</th>
                    <th>Jumlah Siswa</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($groups as $g)
                <tr>
                    <td><b>{{ $g->name }}</b></td>
                    <td>{{ $g->min_age }}–{{ $g->max_age }} tahun</td>
                    <td>{{ $g->students_count }} siswa</td>
                    <td><span
                            class="status-pill {{ $g->is_active ? 'paid' : 'unpaid' }}">{{ $g->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                    </td>
                    <td class="text-end"><a class="btn btn-sm btn-light" href="{{ route('kelompok-usia.edit', $g) }}"><i
                                class="fa fa-pen"></i></a>
                        <form class="d-inline" method="POST" action="{{ route('kelompok-usia.destroy', $g) }}"
                            onsubmit="return confirm('Hapus kelompok ini?')">@csrf @method('DELETE')<button
                                class="btn btn-sm btn-light text-danger"><i class="fa fa-trash"></i></button></form>
                    </td>
                </tr>
                @empty<tr>
                    <td colspan="5" class="text-center py-4">Belum ada kelompok usia.</td>
                </tr>@endforelse
            </tbody>
        </table>
    </div>{{ $groups->links() }}
</div>
@endsection