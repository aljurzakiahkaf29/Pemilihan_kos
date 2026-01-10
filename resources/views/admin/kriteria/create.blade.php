@extends('layouts.app')
@section('title', 'Tambah Kriteria Baru')

@section('content')
<div class="max-w-2xl mx-auto">
    
    <div class="mb-6">
        <a href="{{ route('kriteria.index') }}" class="inline-flex items-center text-slate-500 hover:text-indigo-600 font-medium transition">
            <i class="fas fa-arrow-left mr-2"></i> Kembali ke Data Kriteria
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-8">
        <div class="mb-8 border-b border-slate-50 pb-6">
            <h1 class="text-2xl font-bold text-slate-800">Tambah Kriteria</h1>
            <p class="text-slate-500 mt-1">Masukkan atribut kriteria baru untuk penilaian SPK.</p>
        </div>

        <form action="{{ route('kriteria.store') }}" method="POST">
            @csrf
            
            <div class="space-y-6">
                
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">
                        Kode Kriteria <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" 
                           name="kode" 
                           placeholder="Contoh: C6" 
                           class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition font-mono uppercase"
                           required>
                    <p class="text-xs text-slate-400 mt-1">Kode harus unik (tidak boleh sama dengan yang sudah ada).</p>
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">
                        Nama Kriteria <span class="text-slate-500 font-normal">(cth: Luas Kamar, Akses Jalan)</span> <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" 
                           name="nama_kriteria" 
                           placeholder="Masukkan nama kriteria..." 
                           class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                           required>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">
                            Jenis Atribut <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <select name="atribut" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition appearance-none bg-white">
                                <option value="" disabled selected>Pilih Atribut</option>
                                <option value="benefit">Benefit (Semakin Tinggi Semakin Baik)</option>
                                <option value="cost">Cost (Semakin Rendah Semakin Baik)</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-slate-500">
                                <i class="fas fa-chevron-down text-xs"></i>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">
                            Bobot Awal (0-1) <span class="text-rose-500">*</span>
                        </label>
                        <input type="number" 
                               step="0.01" 
                               min="0" 
                               max="1" 
                               name="bobot" 
                               placeholder="0.10" 
                               class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                               required>
                    </div>
                </div>

                <div class="pt-6 mt-6 border-t border-slate-50 flex gap-4">
                    <button type="submit" class="flex-1 bg-indigo-600 text-white font-bold py-3.5 rounded-xl hover:bg-indigo-700 transition shadow-lg shadow-indigo-200">
                        <i class="fas fa-save mr-2"></i> Simpan Kriteria
                    </button>
                    <a href="{{ route('kriteria.index') }}" class="px-6 py-3.5 bg-slate-100 text-slate-600 font-bold rounded-xl hover:bg-slate-200 transition">
                        Batal
                    </a>
                </div>

            </div>
        </form>
    </div>
</div>
@endsection