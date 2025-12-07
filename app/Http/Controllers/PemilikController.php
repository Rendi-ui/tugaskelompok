<?php

namespace App\Http\Controllers;

use App\Models\Pemilik;
use Illuminate\Http\Request;

class PemilikController extends Controller
{
    public function index()
    {
        $pemilik = Pemilik::all();
        return view('pemilik.index', compact('pemilik'));
    }

    public function create()
    {
        return view('pemilik.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pemilik' => 'required',
            'alamat' => 'required',
            'nomor_telepon' => 'required|max:20',
        ]);

        Pemilik::create($request->all());

        return redirect()->route('pemilik.index')->with('success', 'Pemilik berhasil ditambah!');
    }

    public function edit(Pemilik $pemilik)
    {
        return view('pemilik.edit', compact('pemilik'));
    }

    public function update(Request $request, Pemilik $pemilik)
    {
        $request->validate([
            'nama_pemilik' => 'required',
            'alamat' => 'required',
            'nomor_telepon' => 'required|max:20',
        ]);

        $pemilik->update($request->all());
        return redirect()->route('pemilik.index')->with('success', 'Pemilik berhasil diupdate!');
    }

    public function destroy(Pemilik $pemilik)
    {
        $pemilik->delete();
        return redirect()->route('pemilik.index')->with('success', 'Pemilik berhasil dihapus!');
    }
}
