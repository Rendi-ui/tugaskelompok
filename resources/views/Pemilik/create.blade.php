@extends('layout')

@section('title', 'Tambah Pemilik')

@section('content')
<form action="{{ route('pemilik.store') }}" method="POST">
    @csrf

    <label>Nama Pemilik</label>
    <input type="text" name="nama_pemilik" class="form-control" required>

    <label>Alamat</label>
    <input type="text" name="alamat" class="form-control">

    <label>Nomor Telepon</label>
    <input type="text" name="nomor_telepon" class="form-control">

    <button class="btn btn-success mt-3">Simpan</button>
</form>
@endsection
