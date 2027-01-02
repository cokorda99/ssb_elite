@extends('layouts.app') @section('title','Turnamen') @section('heading','Manajemen Turnamen')
@section('content')
<div class="section-head">
    <div>
        <h4>Manajemen Turnamen</h4>
        <p>Kelola banner, jadwal, lokasi, deskripsi, dan jenjang turnamen.</p>
    </div><a href="{{ route('tournaments.create') }}" class="btn btn-elite"><i class="fa fa-plus me-2"></i>Tambah
        Turnamen</a>
</div>
<div class="row g-3">@forelse($tournaments as $t)<div class="col-md-6 col-xl-4">
        <div class="content-card h-100 p-0 overflow-hidden">@if($t->banner_path)<img
                src="{{ asset('storage/'.$t->banner_path) }}" class="w-100" style="height:180px;object-fit:cover">@else
            <div class="d-grid place-items-center" style="height:180px;background:#eaf0f7;color:#20345f;font-size:48px">
                <i class="fa fa-trophy"></i></div>@endif<div class="p-3">
                <div class="d-flex justify-content-between gap-2"><span
                        class="badge text-bg-info">{{ $t->age_level }}</span><span
                        class="badge {{ $t->status==='published'?'text-bg-success':'text-bg-secondary' }}">{{ ucfirst($t->status) }}</span>
                </div>
                <h5 class="fw-bold mt-2" style="color:#20345f">{{ $t->title }}</h5>
                <p class="small text-muted mb-1"><i
                        class="fa fa-calendar me-2"></i>{{ $t->event_at->translatedFormat('d F Y, H:i') }}</p>
                <p class="small text-muted"><i class="fa fa-location-dot me-2"></i>{{ $t->location }}</p>
                <p class="small">{{ \Illuminate\Support\Str::limit($t->description,110) }}</p>
                <div class="d-flex gap-2"><a href="{{ route('tournaments.edit',$t) }}"
                        class="btn btn-outline-elite btn-sm flex-fill">Edit</a>
                    <form method="POST" action="{{ route('tournaments.destroy',$t) }}"
                        onsubmit="return confirm('Hapus turnamen ini?')">@csrf @method('DELETE')<button
                            class="btn btn-outline-danger btn-sm">Hapus</button></form>
                </div>
            </div>
        </div>
    </div>@empty<div class="col-12">
        <div class="content-card text-center py-5 text-muted">Belum ada turnamen. Klik Tambah Turnamen untuk membuat
            informasi baru.</div>
    </div>@endforelse</div>{{ $tournaments->links() }}@endsection