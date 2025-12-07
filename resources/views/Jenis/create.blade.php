@extends('layout')

@section('title', 'Tambah Jenis Hewan')

@section('content')
<form action="{{ route('jenis-hewan.store') }}" method="POST">
    @csrf
    <label>Nama Jenis</label>
    <input type="text" name="nama_jenis" class="form-control" required>
    <button class="btn btn-success mt-3">Simpan</button>
</form>
@endsection
