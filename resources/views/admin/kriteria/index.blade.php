@extends('layouts.app')
@section('title', 'Kriteria & Bobot')

@section('content')
<div class="flex flex-col md:flex-row gap-6">
    <div class="w-full md:w-2/3">
        <a class="p-3 bg-indigo-400 text-bold fw-xl rounded mb-8 text-white" href="{{ route('kriteria.create') }}">Tambah Kriteria</a>
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
            <h3 class="text-lg font-bold text-slate-800 mb-4">Data Kriteria</h3>
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-xs">
                    <tr>
                        <th class="px-4 py-3">Kode</th>
                        <th class="px-4 py-3">Nama Kriteria</th>
                        <th class="px-4 py-3">Atribut</th>
                        <th class="px-4 py-3">Bobot</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($kriteria as $k)
                    <tr>
                        <td class="px-4 py-3 font-mono text-indigo-600">C{{ $loop->iteration }}</td>
                        <td class="px-4 py-3">{{$k->nama_kriteria}}</td>
                        <td class="px-4 py-3"><span class="bg-rose-100 text-rose-600 px-2 py-1 rounded text-xs font-bold">{{$k->atribut}}</span></td>
                        <td class="px-4 py-3 font-bold">{{ $k->bobot }}</td>
                        <td class="px-4 py-3">
                            <form action="{{ route('kriteria.destroy',$k->id) }}" method="post">
                                @csrf
                                @method('delete')
                                <button type="submit" class="bg-red-400 rounded p-3">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                    </tbody>
            </table>
        </div>
    </div>

    <div class="w-full md:w-1/3">
        <div class="bg-indigo-600 rounded-2xl shadow-lg shadow-indigo-200 p-6 text-white">
            <h3 class="text-lg font-bold mb-2">Update Bobot</h3>
            <p class="text-indigo-200 text-sm mb-6">Total bobot harus bernilai 1 (atau 100%).</p>
            
            <form action="{{ route('kriteria.update') }}" method="POST">
                @csrf @method('PUT')
                <div class="space-y-4">
                    @foreach($kriteria as $k)
                    <div>
                        <label class="text-xs font-medium text-indigo-200 uppercase">{{ $k->nama_kriteria }} ({{ $k->kode }})</label>
                        <input type="number" step="0.01" name="bobot[{{ $k->id }}]" value="{{ $k->bobot }}" class="w-full mt-1 bg-indigo-700 border border-indigo-500 rounded-lg px-3 py-2 text-white placeholder-indigo-300 focus:ring-2 focus:ring-white outline-none">
                    </div>
                    @endforeach
                    <button type="submit" class="w-full py-3 bg-white text-indigo-600 font-bold rounded-xl hover:bg-indigo-50 transition mt-4">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection