@extends('layout')

@section('title', 'Daftar Pemilik')

@section('content')
<a href="{{ route('pemilik.create') }}" class="btn btn-primary mb-3">Tambah Pemilik</a>

<table class="table table-bordered">
    <tr>
        <th>Nama</th>
        <th>Alamat</th>
        <th>Telepon</th>
        <th>Aksi</th>
    </tr>

    @foreach($pemilik as $p)
    <tr>
        <td>{{ $p->nama_pemilik }}</td>
        <td>{{ $p->alamat }}</td>
        <td>{{ $p->nomor_telepon }}</td>
        <td>
            <a href="{{ route('pemilik.edit', $p->id) }}" class="btn btn-warning btn-sm">Edit</a>

            <form action="{{ route('pemilik.destroy', $p->id) }}" method="POST" style="display:inline;">
                @csrf @method('DELETE')
                <button class="btn btn-danger btn-sm">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
