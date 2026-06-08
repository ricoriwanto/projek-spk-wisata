

<?php $__env->startSection('content'); ?>
<div class="mb-6">
    <h2 class="text-2xl font-bold text-blue-900">AHP - Normalisasi & Bobot Prioritas</h2>
    <p class="text-gray-500 text-sm mt-1">Nilai kriteria dibagi jumlah kolom, dirata-rata untuk mendapatkan bobot prioritas</p>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="min-w-full text-center border-collapse">
        <thead class="bg-blue-700 text-white">
            <tr>
                <th class="py-3 px-4 border border-blue-800">Kriteria</th>
                <?php $__currentLoopData = $kriteria; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <th class="py-3 px-4 border border-blue-800"><?php echo e($k); ?></th>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <th class="py-3 px-4 border border-blue-800 bg-blue-900">Bobot</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr class="hover:bg-blue-50">
                <td class="py-3 px-4 font-semibold border bg-blue-100 text-blue-900"><?php echo e($row[0]); ?></td>
                <?php for($j = 1; $j <= 5; $j++): ?>
                <td class="py-3 px-4 border"><?php echo e(number_format($row[$j], 3)); ?></td>
                <?php endfor; ?>
                <!-- Penambahan Kolom Bobot Dinamis -->
                <td class="py-3 px-4 border font-bold bg-blue-50 text-blue-700"><?php echo e(number_format($bobot[$i], 3)); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <tr class="bg-blue-200 font-bold">
                <td class="py-3 px-4 border text-blue-900">Total</td>
                <?php for($i = 0; $i < 5; $i++): ?><td class="py-3 px-4 border text-blue-900">1.000</td><?php endfor; ?>
                <td class="py-3 px-4 border text-blue-900">1.000</td>
            </tr>
        </tbody>
    </table>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\spk-wisata\resources\views/ahp/normalisasi.blade.php ENDPATH**/ ?>