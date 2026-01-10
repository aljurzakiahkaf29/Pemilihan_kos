@extends('layouts.app')
@section('title', 'Tambah Kos')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-8">
        <h2 class="text-xl font-bold text-slate-800 mb-6">Tambah Data Kos Baru</h2>
        
        <form action="{{ route('kos.store') }}" method="POST">
            @csrf
            <div class="space-y-5">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Nama Kos</label>
                    <input type="text" name="nama_kos" required class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition">
                </div>

                <div class="grid grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Harga (Rp/Bulan)</label>
                        <input type="number" name="harga" required class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition">
                        <p class="text-xs text-slate-400 mt-1">*Semakin murah semakin prioritas (Cost)</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Jarak ke Kampus (Km)</label>
                        <input type="number" step="0.1" name="jarak" required class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Skor Fasilitas (1-5)</label>
                    <select name="fasilitas" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition">
                        <option value="1">1 - Sangat Kurang</option>
                        <option value="2">2 - Kurang</option>
                        <option value="3">3 - Cukup</option>
                        <option value="4">4 - Bagus</option>
                        <option value="5">5 - Sangat Lengkap</option>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Skor Keamanan (1-5)</label>
                        <input type="number" name="keamanan" min="1" max="5" required class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Skor Kebersihan (1-5)</label>
                        <input type="number" name="kebersihan" min="1" max="5" required class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition">
                    </div>
                </div>

                <div class="pt-4 flex gap-3">
                    <button type="submit" class="px-6 py-3 bg-indigo-600 text-white font-medium rounded-xl hover:bg-indigo-700 transition w-full">Simpan Data</button>
                    <a href="{{ route('kos.index') }}" class="px-6 py-3 bg-slate-100 text-slate-600 font-medium rounded-xl hover:bg-slate-200 transition text-center">Batal</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection