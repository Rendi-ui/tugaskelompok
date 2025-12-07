@extends('layout')

@section('title', 'Edit Jenis Hewan')

@section('content')
<form action="{{ route('jenis-hewan.update', $jenis->id) }}" method="POST">
    @csrf @method('PUT')

    <label>Nama Jenis</label>
    <input type="text" name="nama_jenis" value="{{ $jenis->nama_jenis }}" class="form-control">

    <button class="btn btn-success mt-3">Update</button>
</form>
@endsection
