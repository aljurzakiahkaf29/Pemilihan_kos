<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use Illuminate\Http\Request;

class KriteriaController extends Controller
{
    public function index()
    {
        // Mengambil data urut berdasarkan kode (C1, C2, dst)
        $kriteria = Kriteria::orderBy('id', 'asc')->get();
        return view('admin.kriteria.index', compact('kriteria'));
    }

    public function create() {
        $kriteria = Kriteria::all();
        return view ('admin.kriteria.create', compact('kriteria'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required|unique:kriteria,kode',
            'nama_kriteria' => 'required',
            'atribut' => 'required|in:cost,benefit',
            'bobot' => 'required|numeric',
        ]);

        Kriteria::create($request->all());

        return redirect()->route('kriteria.index')->with('success', 'Kriteria baru berhasil ditambahkan!');
    }

    public function update(Request $request)
    {
        // 1. Validasi dulu agar total tidak sembarangan (Opsional tapi bagus)
        $request->validate([
            'bobot' => 'required|array',
            'bobot.*' => 'required|numeric|min:0|max:1',
        ]);

        // 2. Proses Simpan Loop (Update Massal)
        // Form mengirim data dalam bentuk: bobot[ID] = NILAI
        $data_bobot = $request->bobot;

        foreach ($data_bobot as $id_kriteria => $nilai_bobot) {
            // Cari kriteria berdasarkan ID, lalu update kolom bobotnya
            $kriteria = Kriteria::find($id_kriteria);
            if($kriteria) {
                $kriteria->bobot = $nilai_bobot;
                $kriteria->save();
            }
        }

        // 3. Redirect kembali ke halaman index
        // Saat kembali, function index() akan berjalan lagi dan mengambil data BARU dari database
        // sehingga tabel kiri dan form kanan otomatis terupdate sama.
        return redirect()->route('kriteria.index')->with('success', 'Bobot kriteria berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Kriteria::findOrFail($id)->delete();
        return redirect()->route('kriteria.index')->with('success', 'Kriteria berhasil dihapus!');
    }
}