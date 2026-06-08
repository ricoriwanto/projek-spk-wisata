

<?php $__env->startSection('content'); ?>
<div class="mb-6 flex justify-between items-center">
    <div>
        <h2 class="text-2xl font-bold text-blue-900">SAW - Matriks Keputusan</h2>
        <p class="text-gray-500 text-sm mt-1">Ubah penilaian destinasi (Skala 1-5), lalu klik "Hitung Ulang"</p>
    </div>
    <button type="submit" form="formSaw" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded shadow">
        💾 Hitung Ulang
    </button>
</div>

<form id="formSaw" action="<?php echo e(route('saw.matriks.update')); ?>" method="POST">
    <?php echo csrf_field(); ?>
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
                <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr class="hover:bg-blue-50 border-b">
                    <td class="py-3 px-4 border font-semibold bg-blue-50 text-left text-blue-900"><?php echo e($row[0]); ?></td>
                    <input type="hidden" name="alt[<?php echo e($i); ?>]" value="<?php echo e($row[0]); ?>">
                    <?php for($j = 1; $j <= 5; $j++): ?>
                    <td class="py-1 px-1 border">
                        <input type="number" min="1" max="5" name="nilai[<?php echo e($i); ?>][<?php echo e($j-1); ?>]" value="<?php echo e($row[$j]); ?>" class="w-16 text-center border border-gray-300 rounded py-2 focus:border-blue-500 focus:outline-none">
                    </td>
                    <?php endfor; ?>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</form>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\spk-wisata\resources\views/saw/matriks.blade.php ENDPATH**/ ?>