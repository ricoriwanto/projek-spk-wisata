@extends('layouts.app')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-blue-900">AHP - Uji Konsistensi Logika</h2>
    <p class="text-gray-500 text-sm mt-1">Mengukur konsistensi penilaian; Rasio Konsistensi (CR) idealnya < 0.1</p>
</div>

<div class="bg-white rounded-xl shadow p-0 overflow-hidden max-w-2xl mx-auto">
    <table class="min-w-full text-left border-collapse">
        <thead class="bg-blue-700 text-white">
            <tr>
                <th class="py-3 px-6 border border-blue-800">Indikator Parameter</th>
                <th class="py-3 px-6 border border-blue-800">Nilai Ukur</th>
                <th class="py-3 px-6 border border-blue-800">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <tr class="hover:bg-blue-50 border-b">
                <td class="py-3 px-6 border font-semibold">Lambda Max (λmax)</td>
                <!-- Variabel Dinamis -->
                <td class="py-3 px-6 border text-center">{{ number_format($lambdaMax, 4) }}</td>
                <td class="py-3 px-6 border text-sm text-gray-500">Rata-rata tertimbang perkalian matriks</td>
            </tr>
            <tr class="hover:bg-blue-50 border-b">
                <td class="py-3 px-6 border font-semibold">n (Jumlah Kriteria)</td>
                <td class="py-3 px-6 border text-center">5</td>
                <td class="py-3 px-6 border text-sm text-gray-500">Banyaknya kriteria yang dibandingkan</td>
            </tr>
            <tr class="hover:bg-blue-50 border-b">
                <td class="py-3 px-6 border font-semibold">Consistency Index (CI)</td>
                <!-- Variabel Dinamis -->
                <td class="py-3 px-6 border text-center">{{ number_format($CI, 4) }}</td>
                <td class="py-3 px-6 border text-sm text-gray-500">(λmax - n) / (n - 1)</td>
            </tr>
            <tr class="hover:bg-blue-50 border-b">
                <td class="py-3 px-6 border font-semibold">Random Index (RI)</td>
                <!-- Variabel Dinamis -->
                <td class="py-3 px-6 border text-center">{{ number_format($RI, 4) }}</td>
                <td class="py-3 px-6 border text-sm text-gray-500">Nilai ketetapan RI Saaty untuk n=5</td>
            </tr>
            <tr class="hover:bg-blue-50 border-b">
                <td class="py-3 px-6 border font-semibold">Consistency Ratio (CR)</td>
                <!-- Variabel Dinamis dengan warna kondisional -->
                <td class="py-3 px-6 border text-center font-bold {{ $status == 'Konsisten' ? 'text-blue-700' : 'text-red-700' }}">{{ number_format($CR, 4) }}</td>
                <td class="py-3 px-6 border text-sm text-gray-500">CI / RI</td>
            </tr>
            <!-- Baris Status dengan warna otomatis (Hijau jika Konsisten, Merah jika Tidak) -->
            <tr class="{{ $status == 'Konsisten' ? 'bg-green-100' : 'bg-red-100' }}">
                <td class="py-4 px-6 border font-bold {{ $status == 'Konsisten' ? 'text-green-900' : 'text-red-900' }}">Status Konsistensi</td>
                <td class="py-4 px-6 border text-center font-extrabold {{ $status == 'Konsisten' ? 'text-green-700' : 'text-red-700' }} text-xl" colspan="2">{{ strtoupper($status) }} {{ $status == 'Konsisten' ? '✓' : '✗' }}</td>
            </tr>
        </tbody>
    </table>
</div>
@endsection