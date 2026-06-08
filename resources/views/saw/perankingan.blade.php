@extends('layouts.app')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-blue-900">SAW - Hasil Perankingan</h2>
    <p class="text-gray-500 text-sm mt-1">Perkalian matriks ternormalisasi dengan bobot AHP</p>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="min-w-full text-center border-collapse">
        <thead class="bg-blue-700 text-white">
            <tr>
                <th class="py-3 px-4 border border-blue-800">Alternatif</th>
                <th class="py-3 px-2 border border-blue-800 text-xs">V.C1</th>
                <th class="py-3 px-2 border border-blue-800 text-xs">V.C2</th>
                <th class="py-3 px-2 border border-blue-800 text-xs">V.C3</th>
                <th class="py-3 px-2 border border-blue-800 text-xs">V.C4</th>
                <th class="py-3 px-2 border border-blue-800 text-xs">V.C5</th>
                <th class="py-3 px-4 border border-blue-800 bg-blue-900">Skor Akhir</th>
                <th class="py-3 px-4 border border-blue-800 bg-blue-900">Peringkat</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $row)
            <tr class="hover:bg-blue-50 border-b {{ $row[7] == 1 ? 'bg-yellow-50 font-bold' : '' }}">
                <td class="py-3 px-4 border text-left {{ $row[7] == 1 ? 'text-blue-900' : '' }}">{{ $row[0] }}</td>
                @for ($i = 1; $i <= 5; $i++)
                <!-- Format angka V.C1 sampai V.C5 agar rapi -->
                <td class="py-3 px-2 border">{{ number_format($row[$i], 3) }}</td>
                @endfor
                <!-- Format angka Skor Akhir agar rapi -->
                <td class="py-3 px-4 border bg-blue-50 text-blue-800 font-bold">{{ number_format($row[6], 3) }}</td>
                <td class="py-3 px-4 border">
                    @if($row[7] == 1)
                        <span class="bg-blue-700 text-white px-3 py-1 rounded-full">🥇 {{ $row[7] }}</span>
                    @else
                        {{ $row[7] }}
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection