@extends('layout')

@section('content')

<h3 class="fw-bold mb-4">Daftar Hewan</h3>

<a href="{{ route('hewan.create') }}" class="btn btn-primary mb-3">+ Tambah Hewan</a>

<style>
    .hewan-card img {
        width: 100%;
        height: 160px;
        object-fit: cover;
        border-radius: 12px;
        border: 2px solid #ddd;
        background: #fff;

        transition: transform 0.3s ease, filter 0.3s ease;
    }

     .hewan-card:hover img {
        transform: scale(1.08);     /* sedikit membesar */
        filter: brightness(1.15);   /* sedikit lebih cerah */
    }
</style>

<div class="row">

    @foreach ($hewan as $h)
    <div class="col-md-3 mb-4">
        <div class="card hewan-card">

            {{-- FOTO (PALING SIMPLE & PASTI MUNCUL) --}}
           @if($h->foto)
                    <img src="{{ asset('foto_hewan/'.$h->foto) }}" alt="foto hewan">
            @else
                    <img src="https://via.placeholder.com/300x160?text=No+Image" alt="foto">
            @endif

            <div class="card-body">
                <h5 class="fw-bold">{{ $h->nama_hewan }}</h5>

                <p class="mb-1"><strong>Umur:</strong> {{ $h->umur }} tahun</p>
                <p class="mb-1"><strong>Jenis:</strong> {{ $h->jenis->nama_jenis }}</p>
                <p class="mb-1"><strong>Pemilik:</strong> {{ $h->pemilik->nama_pemilik }}</p>
                <p class="mb-1"><strong>Telepon:</strong> {{ $h->pemilik->nomor_telepon ?? '-' }}</p>

                <div class="mt-3 d-flex justify-content-between">
                    <a href="{{ route('hewan.edit', $h->id) }}" class="btn btn-warning btn-sm">Edit</a>

                    <form action="{{ route('hewan.destroy', $h->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </div>

            </div>

        </div>
    </div>
    @endforeach

</div>

@endsection
