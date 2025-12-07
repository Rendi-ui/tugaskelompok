<?php

namespace App\Http\Controllers;

use App\Models\JenisHewan;
use Illuminate\Http\Request;

class JenisHewanController extends Controller
{
    public function index()
    {
        $jenis = JenisHewan::all();
        return view('jenis.index', compact('jenis'));
    }

    public function create()
    {
        return view('jenis.create');
    }

    public function store(Request $request)
    {
        $request->validate(['nama_jenis' => 'required']);
        JenisHewan::create($request->all());
        return redirect()->route('jenis-hewan.index')->with('success', 'Jenis Hewan berhasil ditambah!');
    }

    public function edit(JenisHewan $jenis_hewan)
    {
        return view('jenis.edit', ['jenis' => $jenis_hewan]);
    }

    public function update(Request $request, JenisHewan $jenis_hewan)
    {
        $request->validate(['nama_jenis' => 'required']);
        $jenis_hewan->update($request->all());
        return redirect()->route('jenis-hewan.index')->with('success', 'Jenis Hewan berhasil diupdate!');
    }

    public function destroy(JenisHewan $jenis_hewan)
    {
        $jenis_hewan->delete();
        return redirect()->route('jenis-hewan.index')->with('success', 'Jenis Hewan berhasil dihapus!');
    }
}
