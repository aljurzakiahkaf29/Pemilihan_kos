<?php

namespace App\Http\Controllers;

use App\Models\Kos;
use App\Models\Kriteria;
use Illuminate\Http\Request;

class TopsisController extends Controller
{
    public function result()
    {
        $kos = Kos::all();
        $kriteria = Kriteria::orderBy('kode', 'asc')->get();

        // Cek jika data kosong
        if ($kos->isEmpty() || $kriteria->isEmpty()) {
            return redirect()->back()->with('error', 'Data Kos atau Kriteria masih kosong!');
        }

        // --- 1. PEMBAGI (Divisor) ---
        // Menghitung akar dari penjumlahan kuadrat setiap kolom kriteria
        $divisors = [];
        foreach ($kriteria as $k) {
            $sumSquared = 0;
            foreach ($kos as $k_item) {
                // Mapping kolom database berdasarkan kode kriteria (hardcoded mapping agar aman)
                $val = $this->getNilai($k_item, $k->kode); 
                $sumSquared += pow($val, 2);
            }
            $divisors[$k->kode] = sqrt($sumSquared);
        }

        // --- 2. NORMALISASI MATRIKS (R) ---
        $normalisasi = [];
        foreach ($kos as $k_item) {
            $row = [];
            $row['nama'] = $k_item->nama_kos;
            foreach ($kriteria as $k) {
                $val = $this->getNilai($k_item, $k->kode);
                // Cegah division by zero
                $row[$k->kode] = $divisors[$k->kode] > 0 ? $val / $divisors[$k->kode] : 0;
            }
            $normalisasi[] = $row;
        }

        // --- 3. MATRIKS TERBOBOT (Y) ---
        $terbobot = [];
        foreach ($normalisasi as $norm) {
            $row = [];
            $row['nama'] = $norm['nama'];
            foreach ($kriteria as $k) {
                $row[$k->kode] = $norm[$k->kode] * $k->bobot;
            }
            $terbobot[] = $row;
        }

        // --- 4. SOLUSI IDEAL POSITIF (A+) & NEGATIF (A-) ---
        $ideal_positif = [];
        $ideal_negatif = [];

        foreach ($kriteria as $k) {
            // Ambil semua nilai pada kolom kriteria tertentu dari matriks terbobot
            $column_values = array_column($terbobot, $k->kode);

            if ($k->atribut == 'benefit') {
                $ideal_positif[$k->kode] = max($column_values);
                $ideal_negatif[$k->kode] = min($column_values);
            } else { // cost
                $ideal_positif[$k->kode] = min($column_values); // Untuk cost, nilai terkecil adalah ideal positif
                $ideal_negatif[$k->kode] = max($column_values);
            }
        }

        // --- 5. JARAK SOLUSI & NILAI PREFERENSI (V) ---
        $hasil_akhir = [];
        foreach ($terbobot as $i => $y) {
            $d_plus = 0;
            $d_min = 0;

            foreach ($kriteria as $k) {
                $d_plus += pow($y[$k->kode] - $ideal_positif[$k->kode], 2);
                $d_min += pow($y[$k->kode] - $ideal_negatif[$k->kode], 2);
            }

            $d_plus = sqrt($d_plus);
            $d_min = sqrt($d_min);

            // Nilai Preferensi (V)
            $score = ($d_min + $d_plus) > 0 ? $d_min / ($d_min + $d_plus) : 0;

            $hasil_akhir[] = [
                'nama_kos' => $kos[$i]->nama_kos,
                'harga' => $kos[$i]->harga,
                'jarak' => $kos[$i]->jarak,
                'nilai' => $score
            ];
        }

        // --- 6. PERANGKINGAN ---
        // Urutkan array berdasarkan nilai (V) dari terbesar ke terkecil
        usort($hasil_akhir, function ($a, $b) {
            return $b['nilai'] <=> $a['nilai'];
        });

        // Kirim semua data ke View
        return view('admin.topsis.result', compact(
            'normalisasi', 
            'terbobot', 
            'ideal_positif', 
            'ideal_negatif', 
            'hasil_akhir',
            'kriteria'
        ));
    }

    // Helper untuk mapping Kode Kriteria (C1, C2) ke Kolom Database
    private function getNilai($kos, $kode_kriteria)
    {
        switch ($kode_kriteria) {
            case 'C1': return $kos->harga;
            case 'C2': return $kos->jarak;
            case 'C3': return $kos->fasilitas;
            case 'C4': return $kos->keamanan;
            case 'C5': return $kos->kebersihan;
            default: return 0;
        }
    }
}