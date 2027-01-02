@extends('layouts.app') @section('title','Edit Turnamen') @section('heading','Edit Turnamen') @section('content')
<div class="section-head">
    <div>
        <h4>Edit Turnamen</h4>
        <p>Perbarui informasi turnamen.</p>
    </div>
</div>
<form method="POST" action="{{ route('tournaments.update',$tournament) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    @include('tournaments.form')
</form>
@endsection