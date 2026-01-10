@extends('layouts.app')
@section('title', 'Cari Rekomendasi')

@section('content')
<div class="max-w-3xl mx-auto py-10 px-6">
    <div class="text-center mb-10">
        <h1 class="text-3xl font-bold text-slate-800">Tentukan Preferensi Kosmu</h1>
        <p class="text-slate-500 mt-2">Isi tingkat kepentingan kriteria di bawah ini agar kami bisa mencarikan kos yang paling pas buat kamu.</p>
    </div>

    <form action="{{ route('front.hitung') }}" method="POST">
        @csrf
        <div class="bg-white rounded-3xl shadow-lg border border-slate-100 p-8 space-y-8">
            
            @foreach($kriteria as $k)
            <div>
                <div class="flex justify-between items-center mb-2">
                    <label class="font-bold text-slate-700 text-lg">{{ $k->nama_kriteria }}</label>
                    <span class="text-xs font-semibold px-2 py-1 rounded bg-slate-100 text-slate-500">
                        {{ $k->atribut == 'cost' ? 'Semakin Rendah Semakin Baik' : 'Semakin Tinggi Semakin Baik' }}
                    </span>
                </div>
                <p class="text-sm text-slate-400 mb-3">Seberapa penting kriteria ini bagimu?</p>
                
                {{-- Input Range / Select 1-5 --}}
                <div class="flex items-center gap-4">
                    <span class="text-sm text-slate-400">Tidak Penting</span>
                    <input type="range" name="preferensi[{{ $k->id }}]" min="1" max="5" value="3" class="w-full h-2 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-indigo-600">
                    <span class="text-sm text-indigo-600 font-bold">Sangat Penting</span>
                </div>
            </div>
            @endforeach

            <button type="submit" class="w-full py-4 bg-indigo-600 text-white font-bold text-lg rounded-xl hover:bg-indigo-700 transition shadow-xl shadow-indigo-200">
                🔍 Hitung Rekomendasi SPK
            </button>
        </div>
    </form>
</div>
@endsection