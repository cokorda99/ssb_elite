@extends('layouts.app') @section('title','Edit Siswa') @section('heading','Edit Siswa') @section('content')
<div class="section-head">
    <div>
        <h4>Edit Data Siswa</h4>
        <p>{{ $student->full_name }} · {{ $student->student_code }}</p>
    </div>
</div>
<form method="POST" enctype="multipart/form-data" action="{{ route('siswa.update',$student) }}">
    @csrf @method('PUT')
    @include('students.form')
</form>
@endsection