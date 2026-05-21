@extends('layouts.index')
@section('content')

<div class="card">
    <div class="card-body">
        
        @if($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <h5 class="card-title">Form Edit Staff</h5>

        <form class="row g-3" method="POST" action="{{ route('staff.update', $staff->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="col-md-12">
                <label class="form-label">NIP</label>
                <input type="text" class="form-control" name="nip" value="{{ old('nip', $staff->nip) }}" placeholder="NIP">
                @error('nip')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-12">
                <label class="form-label">Nama Staff</label>
                <input type="text" class="form-control" name="nama" value="{{ old('nama', $staff->nama) }}" placeholder="Nama Staff">
                @error('nama')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-12">
                <fieldset class="row mb-3">
                    <label class="form-label">Jenis Kelamin</label>
                    <div class="col-sm-10">
                        @foreach($ar_gender as $g)
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="gender" value="{{ $g }}" {{ old('gender', $staff->gender) == $g ? 'checked' : '' }}>
                                <label class="form-check-label">
                                    {{ $g }}
                                </label>
                            </div>
                        @endforeach
                    </div>
                </fieldset>
                @error('gender')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-12">
                <label class="form-label">Alamat</label>
                <textarea class="form-control" name="alamat" cols="50" rows="5">{{ old('alamat', $staff->alamat) }}</textarea>
                @error('alamat')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-12">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" name="email" value="{{ old('email', $staff->email) }}" placeholder="Email">
                @error('email')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="text-center">
                <button type="submit" class="btn btn-primary btn-sm">Update</button>
                <a href="{{ url('/staff') }}" class="btn btn-secondary btn-sm">Batal</a>
            </div>

        </form>
        </div>
</div>

@endsection