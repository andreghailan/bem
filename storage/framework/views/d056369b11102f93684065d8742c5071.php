
<?php $__env->startSection('title', 'Tambah Anggota'); ?>
<?php $__env->startSection('page-title', 'Tambah Anggota'); ?>

<?php $__env->startSection('content'); ?>
<div class="card max-w-3xl">
    <form method="POST" action="<?php echo e(route('dashboard.anggota.store')); ?>" enctype="multipart/form-data" class="space-y-4">
        <?php echo csrf_field(); ?>
        <div class="grid md:grid-cols-2 gap-3">
            <div><label class="form-label">Nama</label><input type="text" name="nama" value="<?php echo e(old('nama')); ?>" class="form-input" required></div>
            <div><label class="form-label">NIM</label><input type="text" name="nim" value="<?php echo e(old('nim')); ?>" class="form-input"></div>
            <div><label class="form-label">Jabatan</label><input type="text" name="jabatan" value="<?php echo e(old('jabatan')); ?>" class="form-input" required></div>
            <div>
                <label class="form-label">Departemen</label>
                <select name="departemen" class="form-input">
                    <option value="">Pengurus Inti (Tidak ada departemen)</option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $departemens; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dep): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <option value="<?php echo e($dep); ?>" <?php echo e(old('departemen') == $dep ? 'selected' : ''); ?>><?php echo e($dep); ?></option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </select>
            </div>
            <div><label class="form-label">Urutan</label><input type="number" name="urutan" value="<?php echo e(old('urutan', 0)); ?>" class="form-input"></div>
            <div><label class="form-label">Foto</label><input type="file" name="foto" class="form-input"></div>
        </div>
        <label class="inline-flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" checked> Aktif</label>
        <div class="flex gap-2"><button type="submit" class="btn-primary">Simpan</button><a href="<?php echo e(route('dashboard.anggota.index')); ?>" class="btn-secondary">Batal</a></div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\user\Documents\bem 2026\bem\resources\views/dashboard/bem/anggota/create.blade.php ENDPATH**/ ?>