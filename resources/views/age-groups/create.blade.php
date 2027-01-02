@extends('layouts.app') @section('title','Tambah Kelompok') @section('heading','Tambah Kelompok Usia')
@section('content')<div class="section-head">
    <div>
        <h4>Tambah Kelompok Usia</h4>
        <p>Buat kategori kelompok latihan baru.</p>
    </div>
</div>
<form method="POST" action="{{ route('kelompok-usia.store') }}">@csrf @include('age-groups.form')</form>@endsection