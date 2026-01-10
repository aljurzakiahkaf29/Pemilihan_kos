@extends('layouts.app')
@section('title', 'Data Kos')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold text-slate-800">Daftar Kos</h2>
    <a href="{{ route('kos.create') }}" class="px-5 py-2.5 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 transition shadow-md text-sm font-medium">
        <i class="fas fa-plus mr-2"></i> Tambah Kos
    </a>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-slate-600">
            <thead class="bg-slate-50 text-xs uppercase font-bold text-slate-500">
                <tr>
                    <th class="px-6 py-4">Nama Kos</th>
                    <th class="px-6 py-4">Harga (Bln)</th>
                    <th class="px-6 py-4">Jarak (Km)</th>
                    <th class="px-6 py-4 text-center">Fasilitas</th>
                    <th class="px-6 py-4 text-center">Keamanan</th>
                    {{-- KOLOM BARU: KEBERSIHAN --}}
                    <th class="px-6 py-4 text-center">Kebersihan</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($kos as $item)
                <tr class="hover:bg-slate-50 transition">
                    <td class="px-6 py-4 font-medium text-slate-800">{{ $item->nama_kos }}</td>
                    <td class="px-6 py-4">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                    <td class="px-6 py-4">{{ $item->jarak }} Km</td>
                    
                    {{-- Tampilan Nilai Kriteria dengan Badge --}}
                    <td class="px-6 py-4 text-center">
                        <span class="px-2.5 py-1 bg-indigo-50 text-indigo-600 rounded-lg text-xs font-bold">{{ $item->fasilitas }}</span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="px-2.5 py-1 bg-teal-50 text-teal-600 rounded-lg text-xs font-bold">{{ $item->keamanan }}</span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="px-2.5 py-1 bg-rose-50 text-rose-600 rounded-lg text-xs font-bold">{{ $item->kebersihan }}</span>
                    </td>

                    {{-- TOMBOL AKSI LENGKAP (Edit & Hapus) --}}
                    <td class="px-6 py-4 text-center">
                        <div class="flex justify-center gap-2">
                            <a href="{{ route('kos.edit', $item->id) }}" class="group p-2 text-indigo-600 hover:bg-indigo-50 rounded-lg transition" title="Edit Data">
                                <i class="fas fa-edit group-hover:scale-110 transition-transform"></i>
                            </a>
                            
                            <form action="{{ route('kos.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data kos {{ $item->nama_kos }}?');">
                                @csrf 
                                @method('DELETE')
                                <button type="submit" class="group p-2 text-rose-500 hover:bg-rose-50 rounded-lg transition" title="Hapus Data">
                                    <i class="fas fa-trash group-hover:scale-110 transition-transform"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-12 text-center text-slate-400">
                        <div class="flex flex-col items-center">
                            <i class="fas fa-folder-open text-4xl mb-3 opacity-50"></i>
                            <p>Belum ada data kos yang ditambahkan.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection