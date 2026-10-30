
<?php $__env->startSection('title', 'Tambah Program Kerja'); ?>
<?php $__env->startSection('page-title', 'Tambah Program Kerja'); ?>

<?php $__env->startSection('content'); ?>
<div class="card max-w-4xl">
    <form method="POST" action="<?php echo e(route('dashboard.program-kerja.store')); ?>" enctype="multipart/form-data" class="space-y-4">
        <?php echo csrf_field(); ?>
        <div class="grid md:grid-cols-2 gap-3">
            <div><label class="form-label">Judul</label><input type="text" name="judul" value="<?php echo e(old('judul')); ?>" class="form-input" required></div>
            <div><label class="form-label">Slug</label><input type="text" name="slug" value="<?php echo e(old('slug')); ?>" class="form-input" required></div>
            <div><label class="form-label">Departemen</label><input type="text" name="departemen" value="<?php echo e(old('departemen')); ?>" class="form-input"></div>
            <div><label class="form-label">Status</label><select name="status" class="form-input" required><option value="aktif">aktif</option><option value="selesai">selesai</option><option value="rencana" selected>rencana</option></select></div>
            <div><label class="form-label">Urutan</label><input type="number" name="urutan" value="<?php echo e(old('urutan', 0)); ?>" class="form-input"></div>
            <div><label class="form-label">Gambar</label><input type="file" name="gambar" class="form-input"></div>
        </div>
        <div><label class="form-label">Deskripsi Singkat</label><textarea name="deskripsi_singkat" rows="3" class="form-input"><?php echo e(old('deskripsi_singkat')); ?></textarea></div>
        <div><label class="form-label">Konten</label><textarea name="konten" rows="8" class="form-input rich-editor"><?php echo e(old('konten')); ?></textarea></div>
        <div class="flex gap-2"><button class="btn-primary" type="submit">Simpan</button><a href="<?php echo e(route('dashboard.program-kerja.index')); ?>" class="btn-secondary">Batal</a></div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/tinymce@7/tinymce.min.js"></script>
<script>tinymce.init({ selector: 'textarea.rich-editor', height: 320, menubar: false });</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\bem\resources\views/dashboard/bem/program-kerja/create.blade.php ENDPATH**/ ?>