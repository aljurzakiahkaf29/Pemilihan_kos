@extends('layouts.app')
@section('title', 'Hasil Rekomendasi')

@section('content')
<div class="max-w-4xl mx-auto py-10 px-6">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-2xl font-bold text-slate-800">Rekomendasi Terbaik Untukmu</h1>
        <a href="{{ route('front.kuesioner') }}" class="text-indigo-600 font-medium hover:underline">Ulangi Kuesioner</a>
    </div>

    <div class="space-y-6">
        @foreach($hasil_akhir as $index => $res)
        <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm flex flex-col md:flex-row gap-6 items-center hover:shadow-md transition relative overflow-hidden">
            
            {{-- Badge Peringkat --}}
            <div class="absolute top-0 left-0 bg-indigo-600 text-white px-4 py-1 rounded-br-2xl font-bold text-sm">
                #{{ $loop->iteration }}
            </div>

            {{-- Info Kos --}}
            <div class="flex-1 w-full pt-4 md:pt-0">
                <h3 class="text-xl font-bold text-slate-800">{{ $res['kos']->nama_kos }}</h3>
                <div class="flex flex-wrap gap-4 mt-2 text-sm text-slate-500">
                    <span><i class="fas fa-money-bill text-green-500 mr-1"></i> Rp {{ number_format($res['kos']->harga) }}</span>
                    <span><i class="fas fa-map-marker-alt text-red-500 mr-1"></i> {{ $res['kos']->jarak }} Km</span>
                    <span><i class="fas fa-star text-yellow-500 mr-1"></i> Fasilitas: {{ $res['kos']->fasilitas }}</span>
                </div>
            </div>

            {{-- Score Match --}}
            <div class="text-center min-w-[100px]">
                <div class="text-3xl font-black text-indigo-600">{{ number_format($res['nilai'] * 100, 0) }}%</div>
                <div class="text-xs text-slate-400 font-medium uppercase tracking-wide">Kecocokan</div>
            </div>

            <!-- <div>
                <a href="{{ route('front.detail', $res['kos']->id) }}" class="px-6 py-3 bg-slate-900 text-white rounded-xl font-medium hover:bg-slate-800 transition block text-center">
                    Detail
                </a>
            </div> -->
        </div>
        @endforeach
    </div>
</div>
@endsection