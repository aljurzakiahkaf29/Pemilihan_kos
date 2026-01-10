<?php

namespace App\Http\Controllers;

use App\Models\Kos;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = Kos::query();

        // Fitur Search
        if ($request->has('search')) {
            $query->where('nama_kos', 'like', '%' . $request->search . '%');
        }

        // Fitur Sorting Sederhana
        if ($request->has('sort')) {
            if ($request->sort == 'price_asc') {
                $query->orderBy('harga', 'asc');
            } elseif ($request->sort == 'distance_asc') {
                $query->orderBy('jarak', 'asc');
            }
        }

        $kos = $query->get();
        return view('user.home', compact('kos'));
    }

    public function ranking()
    {
        // Panggil logika TOPSIS dari TopsisController atau copy logika perhitungannya.
        // Untuk best practice tanpa duplikasi kode, idealnya pakai Service Class.
        // Tapi untuk simplisitas project ini, kita instance TopsisController secara manual
        // atau redirect user ke tampilan hasil yang sudah kita buat tapi versi User.
        
        // Disini kita lakukan kalkulasi ulang (copy logic TopsisController) 
        // agar variabel $hasil_akhir tersedia.
        
        $hasil_akhir = app('App\Http\Controllers\TopsisController')->result()->getData()['hasil_akhir'];
        
        return view('user.ranking', compact('hasil_akhir'));
    }
}