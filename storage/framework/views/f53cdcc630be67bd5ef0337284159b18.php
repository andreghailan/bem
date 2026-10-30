
<?php $__env->startSection('title', 'Edit Layanan'); ?>
<?php $__env->startSection('page-title', 'Edit Layanan'); ?>

<?php $__env->startSection('content'); ?>
<div class="card max-w-3xl">
    <form method="POST" action="<?php echo e(route('dashboard.layanan.update', $item)); ?>" class="space-y-4">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>
        <div class="grid md:grid-cols-2 gap-3">
            <div><label class="form-label">Nama Layanan</label><input type="text" name="nama_layanan" value="<?php echo e(old('nama_layanan', $item->nama_layanan)); ?>" class="form-input" required></div>
            <div><label class="form-label">Icon</label><input type="text" name="icon" value="<?php echo e(old('icon', $item->icon)); ?>" class="form-input"></div>
            <div><label class="form-label">Link Form</label><input type="url" name="link_form" value="<?php echo e(old('link_form', $item->link_form)); ?>" class="form-input"></div>
            <div><label class="form-label">Urutan</label><input type="number" name="urutan" value="<?php echo e(old('urutan', $item->urutan)); ?>" class="form-input"></div>
        </div>
        <div><label class="form-label">Deskripsi</label><textarea name="deskripsi" rows="4" class="form-input"><?php echo e(old('deskripsi', $item->deskripsi)); ?></textarea></div>
        <label class="inline-flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" <?php if(old('is_active', $item->is_active)): echo 'checked'; endif; ?>> Aktif</label>
        <div class="flex gap-2"><button class="btn-primary" type="submit">Perbarui</button><a href="<?php echo e(route('dashboard.layanan.index')); ?>" class="btn-secondary">Batal</a></div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\bem\resources\views/dashboard/bem/layanan/edit.blade.php ENDPATH**/ ?>