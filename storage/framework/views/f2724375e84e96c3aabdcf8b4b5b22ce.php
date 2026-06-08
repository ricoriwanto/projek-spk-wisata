

<?php $__env->startSection('content'); ?>
<div class="mb-6">
    <h2 class="text-2xl font-bold text-blue-900">SAW - Matriks Normalisasi</h2>
    <p class="text-gray-500 text-sm mt-1">Transformasi skala seragam [0, 1]. Cost: Min/Nilai; Benefit: Nilai/Max</p>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="min-w-full text-center border-collapse">
        <thead class="bg-blue-700 text-white">
            <tr>
                <th class="py-3 px-4 border border-blue-800">Alternatif</th>
                <?php $__currentLoopData = $kriteria; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <th class="py-3 px-4 border border-blue-800"><?php echo e($k); ?></th>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr class="hover:bg-blue-50 border-b">
                <td class="py-3 px-4 border font-semibold bg-blue-50 text-left text-blue-900"><?php echo e($row[0]); ?></td>
                <?php for($i = 1; $i <= 5; $i++): ?>
                <td class="py-3 px-4 border"><?php echo e(number_format($row[$i], 2)); ?></td>
                <?php endfor; ?>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\spk-wisata\resources\views/saw/normalisasi.blade.php ENDPATH**/ ?>