@extends('layouts.app')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-blue-900">Visualisasi Data & Hasil Analisis</h2>
    <p class="text-gray-500 text-sm mt-1">Grafik perbandingan Bobot Kriteria dan Perankingan Akhir</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Chart Bobot Kriteria -->
    <div class="bg-white p-6 rounded-xl shadow">
        <h3 class="text-xl font-bold text-blue-900 mb-4">Bobot Prioritas Kriteria (AHP)</h3>
        <canvas id="chartBobot"></canvas>
    </div>

    <!-- Chart Perankingan -->
    <div class="bg-white p-6 rounded-xl shadow">
        <h3 class="text-xl font-bold text-blue-900 mb-4">Perankingan Destinasi Wisata (SAW)</h3>
        <canvas id="chartRank"></canvas>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Data dari Controller
        const bobotLabels = @json($bobotLabels);
        const bobotValues = @json($bobotValues);
        const labels = @json($labels);
        const scores = @json($scores);

        // Warna Biru & Putih gradien
        const ctxBobot = document.getElementById('chartBobot').getContext('2d');
        new Chart(ctxBobot, {
            type: 'bar',
            data: {
                labels: bobotLabels,
                datasets: [{
                    label: 'Bobot Prioritas',
                    data: bobotValues,
                    backgroundColor: [
                        '#1e3a8a', '#2563eb', '#3b82f6', '#60a5fa', '#93c5fd'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { x: { beginAtZero: true, title: { display: true, text: 'Bobot' } } }
            }
        });

        const ctxRank = document.getElementById('chartRank').getContext('2d');
        new Chart(ctxRank, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Skor Akhir (V)',
                    data: scores,
                    backgroundColor: '#2563eb',
                    borderColor: '#1e40af',
                    borderWidth: 1
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { x: { beginAtZero: true, title: { display: true, text: 'Skor SAW' } } }
            }
        });
    });
</script>
@endsection