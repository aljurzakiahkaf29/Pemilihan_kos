<?php

namespace App\Http\Controllers;

use App\Models\Kos;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $total_kos = Kos::count();
        
        try {
            $topsis = app('App\Http\Controllers\TopsisController')->result()->getData()['hasil_akhir'];
            $top_kos = (object) $topsis[0]; // Ambil juara 1
        } catch (\Exception $e) {
            $top_kos = null;
        }

        return view('admin.dashboard', compact('total_kos', 'top_kos'));
    }
}