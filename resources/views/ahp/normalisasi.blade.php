@extends('layouts.app')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-blue-900">AHP - Normalisasi & Bobot Prioritas</h2>
    <p class="text-gray-500 text-sm mt-1">Nilai kriteria dibagi jumlah kolom, dirata-rata untuk mendapatkan bobot prioritas</p>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="min-w-full text-center border-collapse">
        <thead class="bg-blue-700 text-white">
            <tr>
                <th class="py-3 px-4 border border-blue-800">Kriteria</th>
                @foreach($kriteria as $k)
                <th class="py-3 px-4 border border-blue-800">{{ $k }}</th>
                @endforeach
                <th class="py-3 px-4 border border-blue-800 bg-blue-900">Bobot</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $i => $row)
            <tr class="hover:bg-blue-50">
                <td class="py-3 px-4 font-semibold border bg-blue-100 text-blue-900">{{ $row[0] }}</td>
                @for ($j = 1; $j <= 5; $j++)
                <td class="py-3 px-4 border">{{ number_format($row[$j], 3) }}</td>
                @endfor
                <!-- Penambahan Kolom Bobot Dinamis -->
                <td class="py-3 px-4 border font-bold bg-blue-50 text-blue-700">{{ number_format($bobot[$i], 3) }}</td>
            </tr>
            @endforeach
            <tr class="bg-blue-200 font-bold">
                <td class="py-3 px-4 border text-blue-900">Total</td>
                @for ($i = 0; $i < 5; $i++)<td class="py-3 px-4 border text-blue-900">1.000</td>@endfor
                <td class="py-3 px-4 border text-blue-900">1.000</td>
            </tr>
        </tbody>
    </table>
</div>
@endsection