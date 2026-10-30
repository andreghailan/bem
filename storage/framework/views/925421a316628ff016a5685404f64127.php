
<?php $__env->startSection('title', 'Edit Kementerian'); ?>
<?php $__env->startSection('page-title', 'Edit Kementerian'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-2xl">
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
        <form method="POST" action="<?php echo e(route('dashboard.kementerian.update', $kementerian)); ?>" enctype="multipart/form-data" class="space-y-5">
            <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
            <div>
                <label class="form-label">Nama Kementerian</label>
                <input type="text" name="name" value="<?php echo e(old('name', $kementerian->name)); ?>" required class="form-input">
            </div>
            <div>
                <label class="form-label">Deskripsi</label>
                <textarea name="description" rows="3" class="form-input"><?php echo e(old('description', $kementerian->description)); ?></textarea>
            </div>
            <div>
                <label class="form-label">Logo</label>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($kementerian->logo): ?>
                    <img src="<?php echo e(asset('storage/'.$kementerian->logo)); ?>" class="w-16 h-16 rounded-lg mb-2 object-cover" alt="">
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <input type="file" name="logo" accept="image/*" class="form-input">
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary">Perbarui</button>
                <a href="<?php echo e(route('dashboard.kementerian.index')); ?>" class="btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\bem\resources\views/dashboard/kementerian/edit.blade.php ENDPATH**/ ?>