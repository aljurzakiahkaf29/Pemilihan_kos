@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-slate-500 mb-1">Total Data Kos</p>
                <h2 class="text-3xl font-bold text-slate-800">{{ $total_kos ?? 0 }}</h2>
            </div>
            <div class="h-12 w-12 rounded-full bg-blue-50 flex items-center justify-center text-blue-600">
                <i class="fas fa-building text-xl"></i>
            </div>
        </div>
    </div>
    
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-slate-500 mb-1">Kriteria Aktif</p>
                <h2 class="text-3xl font-bold text-slate-800">5</h2>
            </div>
            <div class="h-12 w-12 rounded-full bg-violet-50 flex items-center justify-center text-violet-600">
                <i class="fas fa-list text-xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-slate-500 mb-1">Rekomendasi Terbaik</p>
                <h2 class="text-lg font-bold text-teal-600">{{ $top_kos->nama_kos ?? '-' }}</h2>
            </div>
            <div class="h-12 w-12 rounded-full bg-teal-50 flex items-center justify-center text-teal-600">
                <i class="fas fa-crown text-xl"></i>
            </div>
        </div>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-8 text-center">
    <img src="https://cdni.iconscout.com/illustration/premium/thumb/data-analysis-illustration-download-in-svg-png-gif-file-formats--analytics-business-graph-charts-statistics-pack-science-technology-illustrations-4627885.png" class="h-48 mx-auto mb-4 opacity-80" alt="Welcome">
    <h3 class="text-xl font-bold text-slate-800">Selamat Datang di Sistem Pendukung Keputusan</h3>
    <p class="text-slate-500 mt-2 max-w-lg mx-auto">Kelola data kos, atur bobot kriteria, dan lakukan perhitungan metode TOPSIS untuk mendapatkan rekomendasi kos terbaik.</p>
    <div class="mt-6">
        <a href="{{ route('kos.create') }}" class="inline-block px-6 py-3 bg-indigo-600 text-white font-medium rounded-xl hover:bg-indigo-700 transition shadow-lg shadow-indigo-200">Tambah Data Kos</a>
    </div>
</div>
@endsection