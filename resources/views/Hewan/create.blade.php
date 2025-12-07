@extends('layout')

@section('content')
<h3 class="fw-bold mb-3">Tambah Hewan</h3>

<form action="{{ route('hewan.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
        <label>Nama Hewan</label>
        <input type="text" name="nama_hewan" class="form-control">
    </div>

    <div class="mb-3">
        <label>Umur</label>
        <input type="number" name="umur" class="form-control">
    </div>

    <div class="mb-3">
        <label>Jenis Hewan</label>
        <select name="jenis_id" class="form-control">
            @foreach($jenis as $j)
            <option value="{{ $j->id }}">{{ $j->nama_jenis }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Pemilik</label>
        <select name="pemilik_id" class="form-control">
            @foreach($pemilik as $p)
            <option value="{{ $p->id }}">{{ $p->nama_pemilik }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Nomor Telepon</label>
        <input type="text" name="telepon" class="form-control">
    </div>

    <div class="mb-3">
        <label>Foto Hewan</label>
        <input type="file" name="foto" class="form-control">
    </div>

    <button class="btn btn-primary">Simpan</button>

</form>
@endsection
