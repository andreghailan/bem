
<?php $__env->startSection('title', 'Edit Anggota'); ?>
<?php $__env->startSection('page-title', 'Edit Anggota'); ?>

<?php $__env->startSection('content'); ?>
<div class="card max-w-3xl">
    <form method="POST" action="<?php echo e(route('dashboard.anggota.update', $item)); ?>" enctype="multipart/form-data" class="space-y-4">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>
        <div class="grid md:grid-cols-2 gap-3">
            <div><label class="form-label">Nama</label><input type="text" name="nama" value="<?php echo e(old('nama', $item->nama)); ?>" class="form-input" required></div>
            <div><label class="form-label">NIM</label><input type="text" name="nim" value="<?php echo e(old('nim', $item->nim)); ?>" class="form-input"></div>
            <div><label class="form-label">Jabatan</label><input type="text" name="jabatan" value="<?php echo e(old('jabatan', $item->jabatan)); ?>" class="form-input" required></div>
            <div><label class="form-label">Departemen</label><input type="text" name="departemen" value="<?php echo e(old('departemen', $item->departemen)); ?>" class="form-input"></div>
            <div><label class="form-label">Urutan</label><input type="number" name="urutan" value="<?php echo e(old('urutan', $item->urutan)); ?>" class="form-input"></div>
            <div><label class="form-label">Foto</label><input type="file" name="foto" class="form-input"></div>
        </div>
        <label class="inline-flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" <?php if(old('is_active', $item->is_active)): echo 'checked'; endif; ?>> Aktif</label>
        <div class="flex gap-2"><button type="submit" class="btn-primary">Perbarui</button><a href="<?php echo e(route('dashboard.anggota.index')); ?>" class="btn-secondary">Batal</a></div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\user\Documents\bem 2026\bem\resources\views/dashboard/bem/anggota/edit.blade.php ENDPATH**/ ?>