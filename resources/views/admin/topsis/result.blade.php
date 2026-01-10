@extends('layouts.app')
@section('title', 'Hasil TOPSIS')

@section('content')
<div class="space-y-8">

    <div class="flex justify-between items-end">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Hasil Perhitungan</h2>
            <p class="text-slate-500">Metode TOPSIS (Technique for Order of Preference by Similarity to Ideal Solution)</p>
        </div>
        <button onclick="window.print()" class="px-4 py-2 bg-slate-800 text-white rounded-lg text-sm hover:bg-slate-900 transition">
            <i class="fas fa-print mr-2"></i> Cetak Laporan
        </button>
    </div>

    <div x-data="{ open: true }" class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <button @click="open = !open" class="w-full px-6 py-4 flex justify-between items-center bg-slate-50 hover:bg-slate-100 transition">
            <h3 class="font-bold text-slate-700">1. Matriks Normalisasi (R)</h3>
            <i :class="open ? 'rotate-180' : ''" class="fas fa-chevron-down text-slate-400 transition-transform"></i>
        </button>
        <div x-show="open" class="p-6 overflow-x-auto">
            <table class="w-full text-sm text-center border">
                <thead class="bg-slate-100 font-bold">
                    <tr>
                        <th class="p-3 text-left">Alternatif</th>
                        {{-- LOOPING HEADER DINAMIS --}}
                        @foreach ($kriteria as $k)
                        <th class="p-3 whitespace-nowrap">{{ $k->kode }} <span class="text-xs font-normal text-slate-500">({{ $k->nama_kriteria }})</span></th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($normalisasi as $row)
                    <tr class="border-b">
                        <td class="p-3 text-left font-medium">{{ $row['nama'] }}</td>
                        
                        {{-- LOOPING DATA DINAMIS (KUNCI UTAMA) --}}
                        @foreach ($kriteria as $k)
                        <td class="p-3 text-slate-600">
                            {{-- Mengambil data berdasarkan kode (C1, C2, dst) secara otomatis --}}
                            {{ number_format($row[$k->kode] ?? 0, 4) }}
                        </td>
                        @endforeach

                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
            <h3 class="font-bold text-slate-700 mb-4">2. Matriks Terbobot (Y)</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-center">
                    <thead class="bg-indigo-50 text-indigo-700">
                        <tr>
                            <th class="p-2 text-left">Alt</th>
                            {{-- Loop Header --}}
                            @foreach ($kriteria as $k)
                            <th class="p-2">{{ $k->kode }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($terbobot as $row)
                        <tr class="border-b">
                            <td class="p-2 text-left font-medium">{{ $row['nama'] }}</td>
                            {{-- Loop Data --}}
                            @foreach ($kriteria as $k)
                            <td class="p-2 font-mono">
                                {{ number_format($row[$k->kode] ?? 0, 3) }}
                            </td>
                            @endforeach
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
            <h3 class="font-bold text-slate-700 mb-4">3. Solusi Ideal (+/-)</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-xs">
                    <thead>
                        <tr class="border-b">
                            <th class="p-2 text-left">Kriteria</th>
                            <th class="p-2 text-right">A+ (Positif)</th>
                            <th class="p-2 text-right">A- (Negatif)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($ideal_positif as $key => $value)
                        <tr class="border-b hover:bg-slate-50">
                            <td class="p-2 font-bold text-indigo-600">{{ $key }}</td>
                            <td class="p-2 text-right text-teal-600 font-bold">{{ number_format($value, 3) }}</td>
                            <td class="p-2 text-right text-rose-600 font-bold">{{ number_format($ideal_negatif[$key] ?? 0, 3) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-lg border border-slate-100 overflow-hidden">
            <div class="bg-gradient-to-r from-indigo-600 to-violet-600 px-6 py-4">
                <h3 class="font-bold text-white text-lg">Ranking Final (V)</h3>
            </div>
            <div class="p-0">
                <table class="w-full text-left">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4 text-xs font-bold uppercase text-slate-500">Rank</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase text-slate-500">Nama Kos</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase text-slate-500">Nilai</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($hasil_akhir as $index => $res)
                        <tr class="hover:bg-indigo-50/30 transition">
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center w-8 h-8 rounded-full {{ $loop->first ? 'bg-yellow-400 text-white' : 'bg-slate-200' }} font-bold">
                                    {{ $loop->iteration }}
                                </div>
                            </td>
                            <td class="px-6 py-4 font-bold text-slate-800">{{ $res['nama_kos'] }}</td>
                            <td class="px-6 py-4 font-mono text-indigo-600 font-bold">{{ number_format($res['nilai'], 4) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection