@extends('layouts.app')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <h2 class="text-2xl font-bold text-blue-900">SAW - Matriks Keputusan</h2>
        <p class="text-gray-500 text-sm mt-1">Ubah penilaian destinasi (Skala 1-5), lalu klik "Hitung Ulang"</p>
    </div>
    <button type="submit" form="formSaw" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded shadow">
        💾 Hitung Ulang
    </button>
</div>

<form id="formSaw" action="{{ route('saw.matriks.update') }}" method="POST">
    @csrf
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
                @foreach($data as $i => $row)
                <tr class="hover:bg-blue-50 border-b">
                    <td class="py-3 px-4 border font-semibold bg-blue-50 text-left text-blue-900">{{ $row[0] }}</td>
                    <input type="hidden" name="alt[{{ $i }}]" value="{{ $row[0] }}">
                    @for ($j = 1; $j <= 5; $j++)
                    <td class="py-1 px-1 border">
                        <input type="number" min="1" max="5" name="nilai[{{ $i }}][{{ $j-1 }}]" value="{{ $row[$j] }}" class="w-16 text-center border border-gray-300 rounded py-2 focus:border-blue-500 focus:outline-none">
                    </td>
                    @endfor
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</form>
@endsection