@extends('layout')

@section('title', 'Edit Hewan')

@section('content')
<form action="{{ route('hewan.update', $hewan->id) }}" method="POST">
    @csrf @method('PUT')

    <label>Nama Hewan</label>
    <input type="text" name="nama_hewan" class="form-control" value="{{ $hewan->nama_hewan }}">

    <label>Umur</label>
    <input type="number" name="umur" class="form-control" value="{{ $hewan->umur }}">

    <label>Jenis Hewan</label>
    <select name="jenis_id" class="form-control">
        @foreach($jenis as $j)
            <option value="{{ $j->id }}" {{ $hewan->jenis_id == $j->id ? 'selected' : '' }}>
                {{ $j->nama_jenis }}
            </option>
        @endforeach
    </select>

    <label>Pemilik</label>
    <select name="pemilik_id" class="form-control">
        @foreach($pemilik as $p)
            <option value="{{ $p->id }}" {{ $hewan->pemilik_id == $p->id ? 'selected' : '' }}>
                {{ $p->nama_pemilik }}
            </option>
        @endforeach
    </select>

    <button class="btn btn-success mt-3">Update</button>
</form>
@endsection
