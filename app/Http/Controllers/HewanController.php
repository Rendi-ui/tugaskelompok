<?php

namespace App\Http\Controllers;

use App\Models\Hewan;
use App\Models\JenisHewan;
use App\Models\Pemilik;
use Illuminate\Http\Request;

class HewanController extends Controller
{
    public function index()
    {
        $hewan = Hewan::with(['jenis', 'pemilik'])->get();
        return view('hewan.index', compact('hewan'));
    }

    public function create()
    {
        $jenis = JenisHewan::all();
        $pemilik = Pemilik::all();
        return view('hewan.create', compact('jenis', 'pemilik'));
    }

    public function store(Request $request)
{
    $request->validate([
        'nama_hewan' => 'required',
        'umur' => 'required|numeric',
        'jenis_id' => 'required',
        'pemilik_id' => 'required',
        'telepon' => 'nullable',
        'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
    ]);

    $path = null;
    if ($request->hasFile('foto')) {
        // Simpan manual ke public/foto_hewan
        $file = $request->file('foto');
        $nama_file = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('foto_hewan'), $nama_file);

        // Simpan nama file ke database
        $path = $nama_file;
    }

    Hewan::create([
        'nama_hewan' => $request->nama_hewan,
        'umur' => $request->umur,
        'jenis_id' => $request->jenis_id,
        'pemilik_id' => $request->pemilik_id,
        'telepon' => $request->telepon,
        'foto' => $path   // <-- SUDAH BENAR SEKARANG
    ]);

    return redirect()->route('hewan.index')->with('success', 'Data berhasil ditambahkan!');
}

    public function edit(Hewan $hewan)
    {
        $jenis = JenisHewan::all();
        $pemilik = Pemilik::all();
        return view('hewan.edit', compact('hewan', 'jenis', 'pemilik'));
    }

   public function update(Request $request, Hewan $hewan)
{
    $request->validate([
        'nama_hewan' => 'required',
        'umur' => 'required|numeric',
        'jenis_id' => 'required',
        'pemilik_id' => 'required',
        'telepon' => 'nullable',
        'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
    ]);

    $nama_file = $hewan->foto;

    if ($request->hasFile('foto')) {

        // Hapus foto lama
        if ($hewan->foto && file_exists(public_path('foto_hewan/'.$hewan->foto))) {
            unlink(public_path('foto_hewan/'.$hewan->foto));
        }

        // Upload foto baru
        $file = $request->file('foto');
        $nama_file = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('foto_hewan'), $nama_file);
    }

    $hewan->update([
        'nama_hewan' => $request->nama_hewan,
        'umur' => $request->umur,
        'jenis_id' => $request->jenis_id,
        'pemilik_id' => $request->pemilik_id,
        'telepon' => $request->telepon,
        'foto' => $nama_file
    ]);

    return redirect()->route('hewan.index')->with('success', 'Data berhasil diupdate!');
}
    public function destroy(Hewan $hewan)
    {
        $hewan->delete();
        return redirect()->route('hewan.index')->with('success', 'Data berhasil dihapus!');
    }
}
