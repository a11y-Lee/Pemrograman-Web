@extends('layouts.index')
@section('content')

<div class="container-fluid">
    
    <h3 class="mb-3">Daftar Staff (Tampilan Card)</h3>
    <div class="row g-3 mb-5">
        @foreach ($ar_staff as $row)
            <div class="col-md-4 col-sm-6">
                <div class="card h-100" style="width: 100%;">
                    <img src="{{ asset('images/profile.jpg') }}" class="card-img-top" alt="Profile Staff">
                    <div class="card-body">
                        <h5 class="card-title">{{ $row->nama }}</h5>
                        <p class="card-text mb-1"><strong>NIP:</strong> {{ $row->nip }}</p>
                        <p class="card-text"><strong>Gender:</strong> {{ $row->gender }}</p>
                        <a href="{{ route('staff.show', $row->id) }}" class="btn btn-primary btn-sm">Detail</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <hr>

    <h3 class="my-3">Daftar Staff (Tampilan Tabel)</h3>
    <table class="table table-striped table-hover align-middle">
        <thead>
            <tr>
                @foreach($ar_judul as $jdl)
                    <th scope="col">{{ $jdl }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @php $no = 1; @endphp @foreach ($ar_staff as $row)
                <tr>
                    <th scope="row">{{ $no++ }}</th>
                    <td>{{ $row->nip }}</td>
                    <td>{{ $row->nama }}</td>
                    <td>{{ $row->gender }}</td>
                    <td>{{ $row->alamat }}</td> <td>{{ $row->email }}</td>
                    <td>
                        <td>{{ $row->foto ?? 'No Image' }}</td>
                    </td>
                    <td>
                        <form onsubmit="return confirm('Apakah Anda Yakin ingin menghapus data ini?');" action="{{ route('staff.destroy', $row) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            
                            <a class="btn btn-info btn-sm text-white" href="{{ route('staff.show', $row->id) }}" title="Detail Staff">
                                <i class="bi bi-eye"></i>
                            </a>
                            
                            <a class="btn btn-warning btn-sm text-white" href="{{ route('staff.edit', $row->id) }}" title="Ubah Staff">
                                <i class="bi bi-pencil-fill"></i>
                            </a>
                            
                            <button type="submit" class="btn btn-danger btn-sm" title="Hapus Staff">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach 
        </tbody>
    </table>

</div>

@endsection