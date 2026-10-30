
<?php $__env->startSection('title', 'Edit Program Kerja'); ?>
<?php $__env->startSection('page-title', 'Edit Program Kerja'); ?>

<?php $__env->startSection('content'); ?>
<div class="card max-w-4xl">
    <form method="POST" action="<?php echo e(route('dashboard.program-kerja.update', $item)); ?>" enctype="multipart/form-data" class="space-y-4">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>
        <div class="grid md:grid-cols-2 gap-3">
            <div><label class="form-label">Judul</label><input type="text" name="judul" value="<?php echo e(old('judul', $item->judul)); ?>" class="form-input" required></div>
            <div><label class="form-label">Slug</label><input type="text" name="slug" value="<?php echo e(old('slug', $item->slug)); ?>" class="form-input" required></div>
            <div><label class="form-label">Departemen</label><input type="text" name="departemen" value="<?php echo e(old('departemen', $item->departemen)); ?>" class="form-input"></div>
            <div><label class="form-label">Status</label><select name="status" class="form-input" required><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['aktif','selesai','rencana']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?><option value="<?php echo e($st); ?>" <?php if(old('status', $item->status)===$st): echo 'selected'; endif; ?>><?php echo e($st); ?></option><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?></select></div>
            <div><label class="form-label">Urutan</label><input type="number" name="urutan" value="<?php echo e(old('urutan', $item->urutan)); ?>" class="form-input"></div>
            <div><label class="form-label">Gambar</label><input type="file" name="gambar" class="form-input"></div>
        </div>
        <div><label class="form-label">Deskripsi Singkat</label><textarea name="deskripsi_singkat" rows="3" class="form-input"><?php echo e(old('deskripsi_singkat', $item->deskripsi_singkat)); ?></textarea></div>
        <div><label class="form-label">Konten</label><textarea name="konten" rows="8" class="form-input rich-editor"><?php echo e(old('konten', $item->konten)); ?></textarea></div>
        <div class="flex gap-2"><button class="btn-primary" type="submit">Perbarui</button><a href="<?php echo e(route('dashboard.program-kerja.index')); ?>" class="btn-secondary">Batal</a></div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/tinymce@7/tinymce.min.js"></script>
<script>tinymce.init({ selector: 'textarea.rich-editor', height: 320, menubar: false });</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\bem\resources\views/dashboard/bem/program-kerja/edit.blade.php ENDPATH**/ ?>