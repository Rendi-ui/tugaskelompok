@extends('layout')

@section('title', 'Daftar Jenis Hewan')

@section('content')
<a href="{{ route('jenis-hewan.create') }}" class="btn btn-primary mb-3">Tambah Jenis</a>

<table class="table table-bordered">
    <tr>
        <th>Nama Jenis</th>
        <th>Aksi</th>
    </tr>

    @foreach($jenis as $j)
    <tr>
        <td>{{ $j->nama_jenis }}</td>
        <td>
            <a href="{{ route('jenis-hewan.edit', $j->id) }}" class="btn btn-warning btn-sm">Edit</a>

            <form action="{{ route('jenis-hewan.destroy', $j->id) }}" method="POST" style="display:inline;">
                @csrf @method('DELETE')
                <button class="btn btn-danger btn-sm">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
