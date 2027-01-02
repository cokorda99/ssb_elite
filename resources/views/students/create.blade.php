@extends('layouts.app') @section('title','Tambah Siswa') @section('heading','Tambah Siswa') @section('content')
<div class="section-head">
    <div>
        <h4>Tambah Siswa</h4>
        <p>Masukkan data pemain baru.</p>
    </div>
</div>
<form method="POST" enctype="multipart/form-data" action="{{ route('siswa.store') }}">@csrf @include('students.form')
</form>@endsection