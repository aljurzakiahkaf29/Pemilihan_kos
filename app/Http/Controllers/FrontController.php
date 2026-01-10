<?php

namespace App\Http\Controllers;

use App\Models\Kos;
use App\Models\Kriteria;
use Illuminate\Http\Request;

class FrontController extends Controller
{
    // 1. Halaman Utama (List Kos & Filter)
    public function index(Request $request)
    {
        $query = Kos::query();

        // Fitur Pencarian Sederhana
        if ($request->has('search') && $request->search != '') {
            $query->where('nama_kos', 'like', '%' . $request->search . '%')
                  ->orWhere('fasilitas', 'like', '%' . $request->search . '%');
        }

        // Fitur Filter Harga
        if ($request->has('max_harga') && $request->max_harga != '') {
            $query->where('harga', '<=', $request->max_harga);
        }

        $kos = $query->get();
        return view('user.home', compact('kos'));
    }

    // 2. Halaman Detail Kos
    public function detail($id)
    {
        $kos = Kos::findOrFail($id);
        return view('user.detail', compact('kos'));
    }

    // 3. Halaman Kuesioner (Input Bobot Preferensi User)
    public function kuesioner()
    {
        $kriteria = Kriteria::all();
        return view('user.kuesioner', compact('kriteria'));
    }

    // 4. Proses Hitung TOPSIS Personal (User)
    public function hitung(Request $request)
    {
        // A. Ambil Data
        $kos = Kos::all();
        $kriteria = Kriteria::orderBy('kode', 'asc')->get();
        
        // B. Ambil Bobot dari Inputan User (Bukan dari Database)
        // User mengirim array: preferensi[ID_KRITERIA] = NILAI (1-5)
        $input_user = $request->preferensi; 
        
        // Normalisasi Bobot User agar totalnya 1 (wajib untuk TOPSIS)
        $total_nilai_user = array_sum($input_user);
        $bobot_user = [];
        foreach($input_user as $id => $val) {
            // Rumus: Nilai User / Total Nilai Semua Kriteria
            $bobot_user[$id] = $total_nilai_user > 0 ? $val / $total_nilai_user : 0;
        }

        // C. LOGIKA TOPSIS (Versi User)
        
        // 1. Pembagi (Divisor)
        $divisors = [];
        foreach ($kriteria as $k) {
            $sumSquared = 0;
            foreach ($kos as $k_item) {
                $val = $this->getNilai($k_item, $k->kode);
                $sumSquared += pow($val, 2);
            }
            $divisors[$k->kode] = sqrt($sumSquared);
        }

        // 2. Normalisasi & Terbobot (Langsung digabung biar cepat)
        // 3. Solusi Ideal
        // 4. Jarak & Preferensi
        
        // Saya persingkat logikanya disini agar muat (mirip TopsisController, tapi pakai $bobot_user)
        // ... (Logic Matriks R) ...
        // ... (Logic Matriks Y pakai $bobot_user[$k->id]) ...
        
        // Kita hitung cepat hasil akhirnya saja:
        $hasil_akhir = [];
        
        // --- LOGIKA LENGKAP TOPSIS VERSI CEPAT ---
        $terbobot = [];
        foreach ($kos as $k_item) {
            $row = [];
            foreach ($kriteria as $k) {
                $raw_val = $this->getNilai($k_item, $k->kode);
                $norm = $divisors[$k->kode] > 0 ? $raw_val / $divisors[$k->kode] : 0;
                // PENTING: Pakai bobot dari user
                $row[$k->kode] = $norm * $bobot_user[$k->id]; 
            }
            $terbobot[] = array_merge(['nama' => $k_item->nama_kos, 'data' => $k_item], $row);
        }

        // Cari A+ dan A-
        $ideal_positif = []; $ideal_negatif = [];
        foreach ($kriteria as $k) {
            $col = array_column($terbobot, $k->kode);
            if ($k->atribut == 'benefit') {
                $ideal_positif[$k->kode] = max($col);
                $ideal_negatif[$k->kode] = min($col);
            } else {
                $ideal_positif[$k->kode] = min($col);
                $ideal_negatif[$k->kode] = max($col);
            }
        }

        // Hitung Jarak & V
        foreach ($terbobot as $y) {
            $d_plus = 0; $d_min = 0;
            foreach ($kriteria as $k) {
                $d_plus += pow($y[$k->kode] - $ideal_positif[$k->kode], 2);
                $d_min += pow($y[$k->kode] - $ideal_negatif[$k->kode], 2);
            }
            $d_plus = sqrt($d_plus); $d_min = sqrt($d_min);
            $score = ($d_min + $d_plus) > 0 ? $d_min / ($d_min + $d_plus) : 0;

            $hasil_akhir[] = [
                'kos' => $y['data'], // Object Kos asli
                'nilai' => $score
            ];
        }

        // Ranking
        usort($hasil_akhir, function ($a, $b) { return $b['nilai'] <=> $a['nilai']; });

        return view('user.hasil_rekomendasi', compact('hasil_akhir'));
    }

    private function getNilai($kos, $kode) {
        switch (strtoupper($kode)) {
            case 'C1': return $kos->harga;
            case 'C2': return $kos->jarak;
            case 'C3': return $kos->fasilitas;
            case 'C4': return $kos->keamanan;
            case 'C5': return $kos->kebersihan;
            default: return 0;
        }
    }
}