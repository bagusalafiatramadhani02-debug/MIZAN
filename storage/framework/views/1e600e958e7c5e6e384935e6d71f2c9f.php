<?php $__env->startSection('title', 'Kelola Role - MIZAN'); ?>
<?php $__env->startSection('header', 'Kelola Role'); ?>

<?php $__env->startSection('content'); ?>
<div class="tabel">
    <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 border-b text-gray-600 text-sm uppercase">
                        <th class="py-3 px-6">ID</th>
                        <th class="py-3 px-6">Nama Role</th>
                        <th class="py-3 px-6">Jumlah User</th>
                        <th class="py-3 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 text-gray-700">
                    <?php $__empty_1 = true; $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-gray-50">
                            <td class="py-3 px-6"><?php echo e($role->id); ?></td>
                            <td class="py-3 px-6 font-medium"><?php echo e($role->name); ?></td>
                            <td class="py-3 px-6">
                                <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">
                                    <?php echo e($role->users_count); ?> user
                                </span>
                            </td>
                            <td class="py-3 px-6 text-right space-x-2">
                                <a href="#" class="text-indigo-600 hover:underline text-sm">Edit</a>
                                <a href="#" class="text-red-600 hover:underline text-sm">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="4" class="py-6 px-6 text-center text-gray-500">
                                Belum ada data role.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\MIZAN\resources\views/role/index.blade.php ENDPATH**/ ?>