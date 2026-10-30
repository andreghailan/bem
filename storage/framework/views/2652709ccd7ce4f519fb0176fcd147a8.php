
<?php $__env->startSection('title', 'Edit Galeri'); ?>
<?php $__env->startSection('page-title', 'Edit Galeri'); ?>

<?php $__env->startSection('content'); ?>
<div class="card max-w-3xl">
    <form method="POST" action="<?php echo e(route('dashboard.galeri.update', $item)); ?>" enctype="multipart/form-data" class="space-y-4">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>
        <div><label class="form-label">Judul Kegiatan</label><input type="text" name="judul_kegiatan" value="<?php echo e(old('judul_kegiatan', $item->judul_kegiatan)); ?>" class="form-input" required></div>
        <div><label class="form-label">Foto</label><input type="file" name="foto" class="form-input"></div>
        <div class="grid md:grid-cols-2 gap-3"><div><label class="form-label">Tanggal Kegiatan</label><input type="date" name="tanggal_kegiatan" value="<?php echo e(old('tanggal_kegiatan', optional($item->tanggal_kegiatan)->format('Y-m-d'))); ?>" class="form-input"></div><div><label class="form-label">Urutan</label><input type="number" name="urutan" value="<?php echo e(old('urutan', $item->urutan)); ?>" class="form-input"></div></div>
        <div><label class="form-label">Keterangan</label><textarea name="keterangan" rows="4" class="form-input"><?php echo e(old('keterangan', $item->keterangan)); ?></textarea></div>
        <div class="flex gap-2"><button class="btn-primary">Perbarui</button><a href="<?php echo e(route('dashboard.galeri.index')); ?>" class="btn-secondary">Batal</a></div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\bem\resources\views/dashboard/bem/galeri/edit.blade.php ENDPATH**/ ?>