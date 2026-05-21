@extends('layouts.index')
@section('content')
<div class="card">
    <div class="card-body">
        <br />
        @if($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <h5 class="card-title">Form Staff</h5>
        <!-- No Labels Form -->
        <form class="row g-3" method="POST" action="{{ route('staff.store') }}"
            enctype="multipart/form-data">
            @csrf
            {{!–- FORM STAFF --}}
        </form>
    </div>
</div>
@endsection
<form class="row g-3" method="POST" action="{{ route('staff.store') }}" enctype="multipart/form-data">
    @csrf

    <div class="col-md-12">
        <label for="nip" class="form-label">NIP</label>
        <input type="text" class="form-control @error('nip') is-invalid @enderror" name="nip" value="{{ old('nip') }}" placeholder="NIP">
        @error('nip')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-12">
        <label for="nama" class="form-label">Nama</label>
        <input type="text" class="form-control @error('nama') is-invalid @enderror" name="nama" value="{{ old('nama') }}" placeholder="Nama Staff">
        @error('nama')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-12">
        <fieldset class="row mb-3">
            <label class="form-label">Jenis Kelamin</label>
            <div class="col-sm-10">
                @foreach($ar_gender as $g)
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="gender" value="{{ $g }}" {{ old('gender') == $g ? 'checked' : '' }}>
                        <label class="form-check-label">
                            {{ $g }}
                        </label>
                    </div>
                @endforeach
            </div>
        </fieldset>
        @error('gender')
            <font color="red">{{ $message }}</font>
        @enderror
    </div>

    <div class="col-md-12">
        <label for="alamat" class="form-label">Alamat</label>
        <textarea class="form-control @error('alamat') is-invalid @enderror" name="alamat" cols="50" rows="5" placeholder="Alamat">{{ old('alamat') }}</textarea>
        @error('alamat')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-12">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" placeholder="Email">
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="text-center">
        <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
        <a href="{{ url('/staff') }}" class="btn btn-secondary btn-sm">Batal</a>
    </div>

</form>