
<?php $__env->startSection('title', 'Nilai Utama'); ?>
<?php $__env->startSection('page-title', 'Nilai Utama'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-lg font-semibold">Daftar Nilai Utama</h2>
        <a href="<?php echo e(route('dashboard.nilai-utama.create')); ?>" class="btn-primary">Tambah</a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b">
                    <th class="text-left py-2">Urutan</th>
                    <th class="text-left py-2">Icon</th>
                    <th class="text-left py-2">Judul</th>
                    <th class="text-left py-2">Deskripsi</th>
                    <th class="text-right py-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                <tr class="border-b">
                    <td class="py-2"><?php echo e($item->urutan); ?></td>
                    <td class="py-2"><?php echo e($item->icon); ?></td>
                    <td class="py-2 font-medium"><?php echo e($item->judul); ?></td>
                    <td class="py-2 text-gray-600"><?php echo e(\Illuminate\Support\Str::limit($item->deskripsi, 70)); ?></td>
                    <td class="py-2">
                        <div class="flex justify-end gap-2">
                            <a href="<?php echo e(route('dashboard.nilai-utama.edit', $item)); ?>" class="btn-secondary">Edit</a>
                            <form method="POST" action="<?php echo e(route('dashboard.nilai-utama.destroy', $item)); ?>" onsubmit="return confirm('Hapus data ini?')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button class="btn-danger" type="submit">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <tr><td colspan="5" class="py-6 text-center text-gray-500">Belum ada data.</td></tr>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-4"><?php echo e($items->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\bem\resources\views/dashboard/bem/nilai-utama/index.blade.php ENDPATH**/ ?>