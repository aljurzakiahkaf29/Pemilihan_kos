@extends('layouts.app')
@section('title', 'Rekomendasi Terbaik')

@push('styles')
<style> aside { display: none !important; } main { padding: 0 !important; } </style>
@endpush

@section('content')
<div class="max-w-4xl mx-auto py-16 px-6">
    <div class="text-center mb-12">
        <span class="text-indigo-600 font-bold tracking-wider uppercase text-sm">Hasil Analisis TOPSIS</span>
        <h1 class="text-3xl md:text-4xl font-extrabold text-slate-900 mt-2">Rekomendasi Kos Terbaik Untukmu</h1>
        <p class="text-slate-500 mt-4">Sistem telah menghitung berdasarkan kriteria Harga, Jarak, Fasilitas, dan Keamanan.</p>
    </div>

    <div class="space-y-4">
        @foreach($hasil_akhir as $index => $res)
        <div class="flex items-center bg-white p-4 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition">
            <div class="flex-shrink-0 w-12 h-12 flex items-center justify-center rounded-full {{ $index == 0 ? 'bg-yellow-400 text-white ring-4 ring-yellow-100' : 'bg-slate-100 text-slate-600' }} font-bold text-xl mr-6">
                {{ $loop->iteration }}
            </div>

            <div class="flex-1">
                <h3 class="font-bold text-lg text-slate-800">{{ $res['nama_kos'] }}</h3>
                <div class="flex gap-4 text-sm text-slate-500 mt-1">
                    <span><i class="fas fa-tag text-indigo-400 mr-1"></i> Rp {{ number_format($res['harga'], 0, ',', '.') }}</span>
                    <span><i class="fas fa-map-marker-alt text-rose-400 mr-1"></i> {{ $res['jarak'] }} Km</span>
                </div>
            </div>

            <div class="text-right">
                <div class="text-2xl font-bold text-indigo-600">{{ number_format($res['nilai'] * 100, 1) }}%</div>
                <span class="text-xs text-slate-400">Match Score</span>
            </div>
        </div>
        @endforeach
    </div>
    
    <div class="mt-10 text-center">
        <a href="{{ route('home') }}" class="text-slate-600 font-medium hover:text-indigo-600">Kembali ke Beranda</a>
    </div>
</div>
@endsection