<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPK Wisata Jawa Barat</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-blue-50 text-gray-800 flex min-h-screen">
    
    <!-- Sidebar -->
    <aside class="w-64 bg-blue-900 text-white flex flex-col">
        <div class="p-6 bg-blue-950">
            <h1 class="text-xl font-bold tracking-wide">SPK Wisata</h1>
            <p class="text-blue-300 text-xs mt-1">AHP & SAW Method</p>
        </div>
        <nav class="flex-1 p-4 space-y-2 overflow-y-auto">
            <a href="<?php echo e(route('dashboard')); ?>" class="block px-4 py-2.5 rounded-lg <?php echo e(request()->routeIs('dashboard') ? 'bg-blue-700' : 'hover:bg-blue-800'); ?> transition">Dashboard</a>
            
            <p class="text-blue-400 text-xs uppercase tracking-widest mt-6 mb-2 px-4">Tahap AHP</p>
            <a href="<?php echo e(route('ahp.perbandingan')); ?>" class="block px-4 py-2.5 rounded-lg <?php echo e(request()->routeIs('ahp.perbandingan') ? 'bg-blue-700' : 'hover:bg-blue-800'); ?> transition">1. Perbandingan</a>
            <a href="<?php echo e(route('ahp.normalisasi')); ?>" class="block px-4 py-2.5 rounded-lg <?php echo e(request()->routeIs('ahp.normalisasi') ? 'bg-blue-700' : 'hover:bg-blue-800'); ?> transition">2. Normalisasi & Bobot</a>
            <a href="<?php echo e(route('ahp.konsistensi')); ?>" class="block px-4 py-2.5 rounded-lg <?php echo e(request()->routeIs('ahp.konsistensi') ? 'bg-blue-700' : 'hover:bg-blue-800'); ?> transition">3. Konsistensi</a>

            <p class="text-blue-400 text-xs uppercase tracking-widest mt-6 mb-2 px-4">Tahap SAW</p>
            <a href="<?php echo e(route('saw.matriks')); ?>" class="block px-4 py-2.5 rounded-lg <?php echo e(request()->routeIs('saw.matriks') ? 'bg-blue-700' : 'hover:bg-blue-800'); ?> transition">4. Matriks Keputusan</a>
            <a href="<?php echo e(route('saw.normalisasi')); ?>" class="block px-4 py-2.5 rounded-lg <?php echo e(request()->routeIs('saw.normalisasi') ? 'bg-blue-700' : 'hover:bg-blue-800'); ?> transition">5. Normalisasi</a>
            <a href="<?php echo e(route('saw.perankingan')); ?>" class="block px-4 py-2.5 rounded-lg <?php echo e(request()->routeIs('saw.perankingan') ? 'bg-blue-700' : 'hover:bg-blue-800'); ?> transition">6. Perankingan</a>

            <p class="text-blue-400 text-xs uppercase tracking-widest mt-6 mb-2 px-4">Hasil</p>
            <a href="<?php echo e(route('visualisasi')); ?>" class="block px-4 py-2.5 rounded-lg <?php echo e(request()->routeIs('visualisasi') ? 'bg-blue-700' : 'hover:bg-blue-800'); ?> transition">7. Visualisasi</a>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-8 overflow-y-auto">
        <?php echo $__env->yieldContent('content'); ?>
    </main>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\spk-wisata\resources\views/layouts/app.blade.php ENDPATH**/ ?>