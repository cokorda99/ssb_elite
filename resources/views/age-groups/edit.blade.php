@extends('layouts.app') @section('title','Edit Kelompok') @section('heading','Edit Kelompok Usia') @section('content')
<div class="section-head">
    <div>
        <h4>Edit {{ $ageGroup->name }}</h4>
        <p>Perbarui rentang usia dan biaya bulanan.</p>
    </div>
</div>
<form method="POST" action="{{ route('kelompok-usia.update',$ageGroup) }}">@csrf @method('PUT')
    @include('age-groups.form')</form>@endsection