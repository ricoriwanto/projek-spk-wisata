@extends('layouts.app')

@section('content')
<div class="mb-8">
    <h2 class="text-3xl font-bold text-blue-900">Dashboard Sistem Pendukung Keputusan</h2>
    <p class="text-gray-500 mt-2">Penentuan Destinasi Wisata Terbaik di Jawa Barat menggunakan Metode AHP & SAW</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white p-6 rounded-xl shadow border-l-4 border-blue-600">
        <h3 class="text-gray-500 text-sm">Jumlah Kriteria</h3>
        <p class="text-3xl font-bold text-blue-900">{{ count($kriteria) }}</p>
    </div>
    <div class="bg-white p-6 rounded-xl shadow border-l-4 border-blue-600">
        <h3 class="text-gray-500 text-sm">Jumlah Alternatif</h3>
        <p class="text-3xl font-bold text-blue-900">{{ count($alternatif) }}</p>
    </div>
    <div class="bg-white p-6 rounded-xl shadow border-l-4 border-green-500">
        <h3 class="text-gray-500 text-sm">Status Konsistensi</h3>
        <p class="text-3xl font-bold text-green-600">Konsisten</p>
    </div>
</div>

<div class="bg-white p-6 rounded-xl shadow border-t-4 border-blue-600">
    <h3 class="text-xl font-bold text-blue-900 mb-4">🏆 Rekomendasi Terbaik</h3>
    <div class="flex items-center justify-between bg-blue-50 p-4 rounded-lg">
        <div>
            <p class="text-2xl font-bold text-blue-800">{{ $best[0] }}</p>
            <p class="text-gray-600">Peringkat #{{ $best[7] }}</p>
        </div>
        <div class="text-right">
            <p class="text-sm text-gray-500">Skor Akhir (V)</p>
            <p class="text-3xl font-bold text-blue-600">{{ $best[6] }}</p>
        </div>
    </div>
</div>
@endsection