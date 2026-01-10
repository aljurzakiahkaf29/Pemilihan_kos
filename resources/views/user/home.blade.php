@extends('layouts.app') 
@section('title', 'Cari Kos')

@section('content')
<nav class="sticky top-0 z-40 bg-white/80 backdrop-blur-md border-b border-slate-100 px-6 py-4 flex justify-between items-center max-w-7xl mx-auto md:hidden">
    <div class="text-2xl font-bold text-indigo-600 tracking-tight">Kos<span class="text-slate-800">Pilihan</span>.</div>
</nav>

<section class="relative bg-slate-50 py-20 px-6">
    <div class="max-w-4xl mx-auto text-center">
        <h1 class="text-4xl md:text-6xl font-extrabold text-slate-900 leading-tight mb-6">
            Temukan Kos Impian <br> <span class="text-indigo-600">Sesuai Kebutuhanmu</span>
        </h1>
        <p class="text-lg text-slate-500 mb-10 max-w-2xl mx-auto">Gunakan sistem cerdas kami untuk membandingkan harga, jarak, dan fasilitas. Dapatkan rekomendasi terbaik dalam hitungan detik.</p>
        
        <div class="flex justify-center gap-4 mb-12">
            {{-- PERBAIKAN 1: Link ini sekarang mengarah ke Kuesioner --}}
            <a href="{{ route('front.kuesioner') }}" class="px-8 py-3 bg-indigo-600 text-white font-bold rounded-xl hover:bg-indigo-700 transition shadow-lg shadow-indigo-200">
                Mulai Cari Rekomendasi
            </a>
        </div>

        <div class="bg-white p-4 rounded-3xl shadow-xl shadow-slate-200 max-w-3xl mx-auto border border-slate-100">
            <form action="{{ route('home') }}" method="GET" class="flex flex-col md:flex-row gap-4">
                <div class="flex-1">
                    <div class="relative">
                        <i class="fas fa-search absolute left-4 top-3.5 text-slate-400"></i>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama kos atau fasilitas..." class="w-full pl-10 pr-4 py-3 bg-slate-50 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-100 transition">
                    </div>
                </div>
                <div class="w-full md:w-48">
                    <input type="number" name="max_harga" value="{{ request('max_harga') }}" placeholder="Max Harga" class="w-full px-4 py-3 bg-slate-50 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-100 text-slate-600">
                </div>
                <button type="submit" class="px-8 py-3 bg-slate-800 text-white font-bold rounded-xl hover:bg-slate-900 transition">Cari</button>
            </form>
        </div>
    </div>
</section>

<section id="daftarKos" class="max-w-7xl mx-auto px-6 py-16">
    <div class="flex justify-between items-end mb-8">
        <h2 class="text-2xl font-bold text-slate-800">Daftar Kos Terbaru</h2>
        {{-- PERBAIKAN 2: Link ini juga diarahkan ke Kuesioner --}}
        <a href="{{ route('front.kuesioner') }}" class="text-indigo-600 font-medium hover:underline">Lihat Rekomendasi AI &rarr;</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($kos as $item)
        <div class="group bg-white rounded-3xl overflow-hidden border border-slate-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300">
            <div class="h-48 bg-slate-200 relative overflow-hidden group">
                <img src="https://source.unsplash.com/random/400x300/?room,bedroom&sig={{ $item->id }}" alt="Kos" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                <div class="absolute top-4 right-4 bg-white/90 backdrop-blur px-3 py-1 rounded-full text-xs font-bold text-indigo-600">
                    {{ $item->jarak }} Km ke Kampus
                </div>
            </div>
            
            <div class="p-6">
                <div class="flex justify-between items-start mb-2">
                    <h3 class="text-xl font-bold text-slate-800">{{ $item->nama_kos }}</h3>
                    <div class="text-yellow-400 text-sm">
                        <i class="fas fa-star"></i> {{ $item->fasilitas }}
                    </div>
                </div>
                
                <div class="flex items-center gap-2 mb-6 flex-wrap">
                    <span class="px-2 py-1 bg-green-50 text-green-700 text-xs font-bold rounded">Keamanan: {{ $item->keamanan }}</span>
                    <span class="px-2 py-1 bg-blue-50 text-blue-700 text-xs font-bold rounded">Kebersihan: {{ $item->kebersihan }}</span>
                </div>

                <div class="flex items-center justify-between pt-4 border-t border-slate-50">
                    <div>
                        <span class="text-xs text-slate-400">Harga per bulan</span>
                        <div class="text-lg font-bold text-indigo-600">Rp {{ number_format($item->harga, 0, ',', '.') }}</div>
                    </div>
                    {{-- PERBAIKAN 3: Link ke detail kos --}}
                    <a href="{{ route('front.detail', $item->id) }}" class="h-10 w-10 bg-slate-50 rounded-full flex items-center justify-center text-slate-800 hover:bg-indigo-600 hover:text-white transition">
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-3 text-center py-10">
            <p class="text-slate-400">Tidak ada data kos yang ditemukan.</p>
        </div>
        @endforelse
    </div>
</section>
@endsection