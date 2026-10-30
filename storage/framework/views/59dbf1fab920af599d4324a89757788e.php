

<?php $__env->startSection('title', 'Detail LPJ'); ?>
<?php $__env->startSection('page-title', 'Detail LPJ'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-3xl space-y-4">
    <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl p-6 space-y-4">
        <div>
            <p class="text-xs uppercase tracking-wide text-gray-500">Judul</p>
            <h2 class="text-xl font-semibold"><?php echo e($lpj->judul); ?></h2>
        </div>

        <div class="grid sm:grid-cols-2 gap-4 text-sm">
            <div>
                <p class="text-xs uppercase tracking-wide text-gray-500">Uploader</p>
                <p><?php echo e($lpj->uploader->name ?? '-'); ?></p>
            </div>
            <div>
                <p class="text-xs uppercase tracking-wide text-gray-500">Sumber</p>
                <p>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($lpj->uploader_role === 'departemen'): ?>
                        Departemen: <?php echo e($lpj->departemen->name ?? '-'); ?>

                    <?php elseif($lpj->uploader_role === 'kementerian'): ?>
                        Kementerian: <?php echo e($lpj->kementerian->name ?? '-'); ?>

                    <?php else: ?>
                        Admin
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </p>
            </div>
            <div>
                <p class="text-xs uppercase tracking-wide text-gray-500">Tanggal Upload</p>
                <p><?php echo e($lpj->created_at->format('d M Y H:i')); ?></p>
            </div>
            <div>
                <p class="text-xs uppercase tracking-wide text-gray-500">Role Uploader</p>
                <p class="capitalize"><?php echo e($lpj->uploader_role); ?></p>
            </div>
            <div>
                <p class="text-xs uppercase tracking-wide text-gray-500">Status Approval</p>
                <p class="capitalize"><?php echo e($lpj->status ?? 'pending'); ?></p>
            </div>
            <div>
                <p class="text-xs uppercase tracking-wide text-gray-500">Direview Oleh</p>
                <p><?php echo e($lpj->reviewer->name ?? '-'); ?></p>
            </div>
        </div>

        <div>
            <p class="text-xs uppercase tracking-wide text-gray-500">Keterangan</p>
            <p class="text-sm text-gray-700 dark:text-gray-300 whitespace-pre-line"><?php echo e($lpj->keterangan ?: '-'); ?></p>
        </div>

        <div class="flex items-center gap-2 pt-2">
            <a href="<?php echo e(route('dashboard.lpj.download', $lpj)); ?>" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700">Download File</a>
            <a href="<?php echo e(route('dashboard.lpj.index')); ?>" class="px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 text-sm">Kembali</a>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->isAdminLevel()): ?>
        <form method="POST" action="<?php echo e(route('dashboard.lpj.updateStatus', $lpj)); ?>" class="pt-3 border-t border-gray-200 dark:border-gray-700">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PATCH'); ?>
            <div class="flex flex-wrap items-center gap-2">
                <label class="text-sm font-medium">Ubah Status:</label>
                <select name="status" class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['pending', 'review', 'approved', 'rejected']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <option value="<?php echo e($status); ?>" <?php if(($lpj->status ?? 'pending') === $status): echo 'selected'; endif; ?>><?php echo e(ucfirst($status)); ?></option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </select>
                <button type="submit" class="px-4 py-2 rounded-lg bg-green-600 text-white text-sm font-medium hover:bg-green-700">Simpan Status</button>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($lpj->reviewed_at): ?>
                <p class="text-xs text-gray-500 mt-2">Terakhir direview: <?php echo e($lpj->reviewed_at->format('d M Y H:i')); ?></p>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </form>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\bem\resources\views/dashboard/lpj/show.blade.php ENDPATH**/ ?>