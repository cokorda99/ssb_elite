@extends('layouts.app') @section('title','Tambah Turnamen') @section('heading','Tambah Turnamen')
@section('content')
<div class="section-head">
    <div>
        <h4>Tambah Turnamen</h4>
        <p>Lengkapi informasi turnamen akademi.</p>
    </div>
</div>
<form method="POST" action="{{ route('tournaments.store') }}" enctype="multipart/form-data">
    @csrf
    @include('tournaments.form')
</form>
@endsection