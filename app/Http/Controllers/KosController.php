<?php

namespace App\Http\Controllers;

use App\Models\Kos;
use Illuminate\Http\Request;

class KosController extends Controller
{
    public function index()
    {
        $kos = Kos::all();
        return view('admin.kos.index', compact('kos'));
    }

    public function create()
    {
        return view('admin.kos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kos' => 'required',
            'harga' => 'required|numeric',
            'jarak' => 'required|numeric',
            'fasilitas' => 'required|integer|min:1|max:5',
            'keamanan' => 'required|integer|min:1|max:5',
            'kebersihan' => 'required|integer|min:1|max:5',
        ]);

        Kos::create($request->all());

        return redirect()->route('kos.index')->with('success', 'Data Kos berhasil ditambahkan');
    }

    public function edit($id)
    {
        $kos = Kos::findOrFail($id);
        return view('admin.kos.edit', compact('kos'));
    }

    public function update(Request $request, $id)
    {
        $kos = Kos::findOrFail($id);
        $kos->update($request->all());

        return redirect()->route('kos.index')->with('success', 'Data Kos berhasil diperbarui');
    }

    public function destroy($id)
    {
        Kos::findOrFail($id)->delete();
        return redirect()->route('kos.index')->with('success', 'Data Kos berhasil dihapus');
    }
}