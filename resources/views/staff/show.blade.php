@extends('layouts.index')
@section('content')
<div class="card mb-3" style="max-width: 540px;">
    <div class="row g-0">
        <div class="col-md-4">
            <img src="{{ asset('images/profile.jpg') }}"
                class="img-fluid rounded-start" alt="...">
        </div>
        <div class="col-md-8">
            <div class="card-body">
                <h5 class="card-title">Nama: {{ $row->nama }}</h5>
                <p class="card-text">NIP: {{ $row->nip }}</p>
                <p class="card-text">Gender: {{ $row->gender }}</p>
                <p class="card-text">Email: {{ $row->email }}</p>
                <p class="card-text">Alamat: {{ $row->alamat }}</p>
                <hr/>
                <a href="{{ url('/staff') }}" class="btn btn-primary">Back</a>
            </div>
        </div>
    </div>
</div>
@endsection