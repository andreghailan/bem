
<?php $__env->startSection('title', 'Edit Departemen'); ?>
<?php $__env->startSection('page-title', 'Edit Departemen'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-2xl">
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
        <form method="POST" action="<?php echo e(route('dashboard.departemen.update', $departemen)); ?>" class="space-y-5" enctype="multipart/form-data">
            <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
            <div>
                <label class="form-label">Kementerian</label>
                <select name="kementerian_id" class="form-input">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $kementerian; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <option value="<?php echo e($kem->id); ?>" <?php echo e($departemen->kementerian_id == $kem->id ? 'selected' : ''); ?>><?php echo e($kem->name); ?></option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </select>
            </div>
            <div>
                <label class="form-label">Nama Departemen</label>
                <input type="text" name="name" value="<?php echo e(old('name', $departemen->name)); ?>" required class="form-input">
            </div>
            <div>
                <label class="form-label">Deskripsi</label>
                <textarea name="description" rows="3" class="form-input"><?php echo e(old('description', $departemen->description)); ?></textarea>
            </div>
            <div>
                <label class="form-label">Foto Grup (Opsional)</label>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($departemen->foto): ?>
                    <div class="mb-3 relative w-32 h-20 rounded-lg overflow-hidden border border-gray-200">
                        <img src="<?php echo e(Storage::url($departemen->foto)); ?>" alt="Foto <?php echo e($departemen->name); ?>" class="w-full h-full object-cover">
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <input type="file" name="foto" accept="image/*" class="form-input mt-1 block w-full text-sm text-gray-500
                    file:mr-4 file:py-2 file:px-4
                    file:rounded-md file:border-0
                    file:text-sm file:font-semibold
                    file:bg-indigo-50 file:text-indigo-700
                    hover:file:bg-indigo-100">
                <p class="text-xs text-gray-500 mt-1">Biarkan kosong jika tidak ingin mengubah foto. Max 2MB.</p>
            </div>
            <div>
                <label class="form-label">Maks Anggota</label>
                <input type="number" name="max_members" value="<?php echo e(old('max_members', $departemen->max_members)); ?>" min="1" max="20" class="form-input w-32">
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary">Perbarui</button>
                <a href="<?php echo e(route('dashboard.departemen.index')); ?>" class="btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\user\Documents\bem 2026\bem\resources\views/dashboard/departemen/edit.blade.php ENDPATH**/ ?>