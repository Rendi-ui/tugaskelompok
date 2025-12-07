@extends('layout')

@section('title', 'Edit Pemilik')

@section('content')
<form action="{{ route('pemilik.update', $pemilik->id) }}" method="POST">
    @csrf @method('PUT')

    <label>Nama Pemilik</label>
    <input type="text" name="nama_pemilik" class="form-control" value="{{ $pemilik->nama_pemilik }}">

    <label>Alamat</label>
    <input type="text" name="alamat" class="form-control" value="{{ $pemilik->alamat }}">

    <label>Nomor Telepon</label>
    <input type="text" name="nomor_telepon" class="form-control" value="{{ $pemilik->nomor_telepon }}">

    <button class="btn btn-success mt-3">Update</button>
</form>
@endsection
