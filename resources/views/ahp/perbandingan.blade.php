@extends('layouts.app')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <h2 class="text-2xl font-bold text-blue-900">AHP - Matriks Perbandingan Berpasangan</h2>
        <p class="text-gray-500 text-sm mt-1">Ubah nilai pada tabel di bawah, lalu klik "Hitung Ulang"</p>
    </div>
    <button type="submit" form="formAhp" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded shadow">
        💾 Hitung Ulang
    </button>
</div>

<form id="formAhp" action="{{ route('ahp.perbandingan.update') }}" method="POST">
    @csrf
    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="min-w-full text-center border-collapse">
            <thead class="bg-blue-700 text-white">
                <tr>
                    <th class="py-3 px-4 border border-blue-800">Kriteria</th>
                    @foreach($kriteria as $k)
                    <th class="py-3 px-4 border border-blue-800">{{ $k }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($data as $i => $row)
                <tr class="hover:bg-blue-50">
                    <td class="py-3 px-4 font-semibold border bg-blue-100 text-blue-900">{{ $row[0] }}</td>
                    @for ($j = 1; $j <= 5; $j++)
                    <td class="py-1 px-1 border">
                        <!-- Semua input bisa diubah. Diagonal diberi background biru muda (bg-blue-50) agar mudah dibedakan -->
                        <input type="number" step="0.001" name="matriks[{{ $i }}][{{ $j-1 }}]" value="{{ number_format($row[$j], 3) }}" class="w-20 text-center border border-gray-300 rounded py-2 focus:border-blue-500 focus:outline-none {{ $i == ($j-1) ? 'bg-blue-50 font-bold' : '' }}">
                    </td>
                    @endfor
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</form>
@endsection