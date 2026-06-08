@extends('layouts.app')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-blue-900">SAW - Matriks Normalisasi</h2>
    <p class="text-gray-500 text-sm mt-1">Transformasi skala seragam [0, 1]. Cost: Min/Nilai; Benefit: Nilai/Max</p>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="min-w-full text-center border-collapse">
        <thead class="bg-blue-700 text-white">
            <tr>
                <th class="py-3 px-4 border border-blue-800">Alternatif</th>
                @foreach($kriteria as $k)
                <th class="py-3 px-4 border border-blue-800">{{ $k }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach($data as $row)
            <tr class="hover:bg-blue-50 border-b">
                <td class="py-3 px-4 border font-semibold bg-blue-50 text-left text-blue-900">{{ $row[0] }}</td>
                @for ($i = 1; $i <= 5; $i++)
                <td class="py-3 px-4 border">{{ number_format($row[$i], 2) }}</td>
                @endfor
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection