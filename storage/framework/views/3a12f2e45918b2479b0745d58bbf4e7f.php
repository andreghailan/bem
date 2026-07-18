
<?php $__env->startSection('title', 'Departemen'); ?>
<?php $__env->startSection('page-title', 'Manajemen Departemen'); ?>

<?php $__env->startSection('content'); ?>
<div class="flex items-center justify-between mb-6">
    <form method="GET" class="flex gap-2">
        <select name="kementerian_id" onchange="this.form.submit()" class="form-input py-2 text-sm w-48">
            <option value="">Semua Kementerian</option>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $kementerian; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                <option value="<?php echo e($kem->id); ?>" <?php echo e(request('kementerian_id') == $kem->id ? 'selected' : ''); ?>><?php echo e($kem->name); ?></option>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </select>
    </form>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if (\Illuminate\Support\Facades\Blade::check('hasrole', 'super_admin|admin')): ?>
    <a href="<?php echo e(route('dashboard.departemen.create')); ?>" class="btn-primary">
        <i class="fa-solid fa-plus"></i>
        Tambah Departemen
    </a>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>

<div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 dark:bg-gray-700/50 border-b border-gray-100 dark:border-gray-700">
            <tr>
                <th class="text-left px-5 py-3 font-semibold text-gray-600 dark:text-gray-400">Nama</th>
                <th class="text-left px-5 py-3 font-semibold text-gray-600 dark:text-gray-400">Kementerian</th>
                <th class="text-center px-5 py-3 font-semibold text-gray-600 dark:text-gray-400">Anggota</th>
                <th class="text-center px-5 py-3 font-semibold text-gray-600 dark:text-gray-400">Proyek</th>
                <th class="text-right px-5 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $departemen; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dep): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30">
                <td class="px-5 py-3.5">
                    <p class="font-medium text-gray-900 dark:text-white"><?php echo e($dep->name); ?></p>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($dep->description): ?>
                        <p class="text-xs text-gray-400 mt-0.5 line-clamp-1"><?php echo e($dep->description); ?></p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </td>
                <td class="px-5 py-3.5 text-gray-600 dark:text-gray-400"><?php echo e($dep->kementerian->name ?? '-'); ?></td>
                <td class="px-5 py-3.5 text-center">
                    <span class="<?php echo e($dep->users_count >= $dep->max_members ? 'text-red-500' : 'text-gray-600 dark:text-gray-400'); ?>">
                        <?php echo e($dep->users_count); ?>/<?php echo e($dep->max_members); ?>

                    </span>
                </td>
                <td class="px-5 py-3.5 text-center text-gray-600 dark:text-gray-400"><?php echo e($dep->projects_count); ?></td>
                <td class="px-5 py-3.5 text-right">
                    <div class="flex items-center justify-end gap-2">
                        <a href="<?php echo e(route('dashboard.departemen.show', $dep)); ?>" class="text-indigo-600 hover:text-indigo-700 text-xs font-medium">Detail</a>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if (\Illuminate\Support\Facades\Blade::check('hasrole', 'super_admin|admin')): ?>
                        <a href="<?php echo e(route('dashboard.departemen.edit', $dep)); ?>" class="text-gray-500 hover:text-gray-700 text-xs">Edit</a>
                        <form method="POST" action="<?php echo e(route('dashboard.departemen.destroy', $dep)); ?>" onsubmit="return confirm('Hapus departemen ini?')">
                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="text-red-500 hover:text-red-600 text-xs">Hapus</button>
                        </form>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </td>
            </tr>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            <tr><td colspan="5" class="px-5 py-10 text-center text-gray-400 text-sm">Tidak ada departemen</td></tr>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </tbody>
    </table>
</div>

<div class="mt-4"><?php echo e($departemen->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\user\Documents\bem 2026\bem\resources\views/dashboard/departemen/index.blade.php ENDPATH**/ ?>