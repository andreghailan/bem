
<?php $__env->startSection('title', 'Pengguna'); ?>
<?php $__env->startSection('page-title', 'Manajemen Pengguna'); ?>

<?php $__env->startSection('content'); ?>
<div class="flex items-center justify-between mb-6">
    <form method="GET" class="flex gap-2">
        <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Cari nama/email..." class="form-input py-2 text-sm w-56">
        <select name="role" class="form-input py-2 text-sm w-40">
            <option value="">Semua Role</option>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                <option value="<?php echo e($role->name); ?>" <?php echo e(request('role') === $role->name ? 'selected' : ''); ?>><?php echo e(ucfirst(str_replace('_', ' ', $role->name))); ?></option>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </select>
        <button type="submit" class="btn-secondary py-2 text-sm">Filter</button>
    </form>
    <a href="<?php echo e(route('dashboard.users.create')); ?>" class="btn-primary">
        <i class="fa-solid fa-plus"></i>
        Tambah User
    </a>
</div>

<div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 dark:bg-gray-700/50 border-b border-gray-100 dark:border-gray-700">
            <tr>
                <th class="text-left px-5 py-3 font-semibold text-gray-600 dark:text-gray-400">User</th>
                <th class="text-left px-5 py-3 font-semibold text-gray-600 dark:text-gray-400">Role</th>
                <th class="text-left px-5 py-3 font-semibold text-gray-600 dark:text-gray-400">Unit</th>
                <th class="text-left px-5 py-3 font-semibold text-gray-600 dark:text-gray-400">Bergabung</th>
                <th class="text-right px-5 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/20">
                <td class="px-5 py-3.5">
                    <div class="flex items-center gap-3">
                        <img src="<?php echo e($user->avatar_url); ?>" class="w-8 h-8 rounded-full object-cover" alt="">
                        <div>
                            <p class="font-medium text-gray-900 dark:text-white"><?php echo e($user->name); ?></p>
                            <p class="text-xs text-gray-400"><?php echo e($user->email); ?></p>
                        </div>
                    </div>
                </td>
                <td class="px-5 py-3.5">
                    <?php $role = $user->getRoleNames()->first(); ?>
                    <span class="text-xs px-2 py-1 rounded-full font-medium
                        <?php if($role === 'super_admin'): ?> bg-purple-100 text-purple-700
                        <?php elseif($role === 'admin'): ?> bg-blue-100 text-blue-700
                        <?php elseif($role === 'kementerian'): ?> bg-emerald-100 text-emerald-700
                        <?php elseif($role === 'departemen'): ?> bg-amber-100 text-amber-700
                        <?php else: ?> bg-gray-100 text-gray-600 <?php endif; ?>">
                        <?php echo e(ucfirst(str_replace('_', ' ', $role))); ?>

                    </span>
                </td>
                <td class="px-5 py-3.5 text-gray-500 dark:text-gray-400 text-xs">
                    <?php echo e($user->kementerian->name ?? ''); ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->departemen): ?>Â· <?php echo e($user->departemen->name); ?><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </td>
                <td class="px-5 py-3.5 text-gray-400 text-xs"><?php echo e($user->created_at->format('d M Y')); ?></td>
                <td class="px-5 py-3.5 text-right">
                    <div class="flex items-center justify-end gap-2">
                        <a href="<?php echo e(route('dashboard.users.edit', $user)); ?>" class="text-indigo-600 hover:text-indigo-700 text-xs font-medium">Edit</a>
                        <form method="POST" action="<?php echo e(route('dashboard.users.destroy', $user)); ?>" onsubmit="return confirm('Hapus user ini?')">
                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="text-red-500 hover:text-red-600 text-xs">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            <tr><td colspan="5" class="px-5 py-10 text-center text-gray-400 text-sm">Tidak ada user</td></tr>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </tbody>
    </table>
</div>
<div class="mt-4"><?php echo e($users->withQueryString()->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\user\Documents\bem 2026\bem\resources\views/dashboard/users/index.blade.php ENDPATH**/ ?>