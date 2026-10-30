
<?php $__env->startSection('title', 'Pengaturan BEM'); ?>
<?php $__env->startSection('page-title', 'Pengaturan BEM'); ?>

<?php $__env->startSection('content'); ?>
<div class="card max-w-5xl">
    <form method="POST" action="<?php echo e($setting ? route('dashboard.bem-settings.update', $setting) : route('dashboard.bem-settings.store')); ?>" enctype="multipart/form-data" class="space-y-5">
        <?php echo csrf_field(); ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($setting): ?>
            <?php echo method_field('PUT'); ?>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="form-label">Nama BEM</label>
                <input type="text" name="nama_bem" value="<?php echo e(old('nama_bem', $setting->nama_bem ?? '')); ?>" class="form-input" required>
            </div>
            <div>
                <label class="form-label">Periode</label>
                <input type="text" name="periode" value="<?php echo e(old('periode', $setting->periode ?? '')); ?>" class="form-input">
            </div>
            <div>
                <label class="form-label">Universitas</label>
                <input type="text" name="universitas" value="<?php echo e(old('universitas', $setting->universitas ?? '')); ?>" class="form-input">
            </div>
            <div>
                <label class="form-label">Fakultas</label>
                <input type="text" name="fakultas" value="<?php echo e(old('fakultas', $setting->fakultas ?? '')); ?>" class="form-input">
            </div>
            <div>
                <label class="form-label">Nama Presma</label>
                <input type="text" name="nama_presma" value="<?php echo e(old('nama_presma', $setting->nama_presma ?? '')); ?>" class="form-input">
            </div>
            <div>
                <label class="form-label">NIM Presma</label>
                <input type="text" name="nim_presma" value="<?php echo e(old('nim_presma', $setting->nim_presma ?? '')); ?>" class="form-input">
            </div>
            <div>
                <label class="form-label">Nama Wapresma</label>
                <input type="text" name="nama_wapresma" value="<?php echo e(old('nama_wapresma', $setting->nama_wapresma ?? '')); ?>" class="form-input">
            </div>
            <div>
                <label class="form-label">NIM Wapresma</label>
                <input type="text" name="nim_wapresma" value="<?php echo e(old('nim_wapresma', $setting->nim_wapresma ?? '')); ?>" class="form-input">
            </div>
            <div>
                <label class="form-label">YouTube Profile URL</label>
                <input type="url" name="link_youtube_profile" value="<?php echo e(old('link_youtube_profile', $setting->link_youtube_profile ?? '')); ?>" class="form-input">
            </div>
            <div>
                <label class="form-label">Instagram Username</label>
                <input type="text" name="instagram_username" value="<?php echo e(old('instagram_username', $setting->instagram_username ?? '')); ?>" class="form-input">
            </div>
            <div>
                <label class="form-label">Warna Primer</label>
                <input type="color" name="warna_primer" value="<?php echo e(old('warna_primer', $setting->warna_primer ?? '#0f766e')); ?>" class="form-input h-11">
            </div>
            <div>
                <label class="form-label">Warna Sekunder</label>
                <input type="color" name="warna_sekunder" value="<?php echo e(old('warna_sekunder', $setting->warna_sekunder ?? '#f59e0b')); ?>" class="form-input h-11">
            </div>
            <div>
                <label class="form-label">Logo</label>
                <input type="file" name="logo" class="form-input">
            </div>
            <div>
                <label class="form-label">Foto Presma</label>
                <input type="file" name="foto_presma" class="form-input">
            </div>
            <div>
                <label class="form-label">Foto Wapresma</label>
                <input type="file" name="foto_wapresma" class="form-input">
            </div>
        </div>

        <div>
            <label class="form-label">Visi</label>
            <textarea name="visi" rows="3" class="form-input"><?php echo e(old('visi', $setting->visi ?? '')); ?></textarea>
        </div>
        <div>
            <label class="form-label">Misi</label>
            <textarea name="misi" rows="4" class="form-input"><?php echo e(old('misi', $setting->misi ?? '')); ?></textarea>
        </div>

        <button class="btn-primary" type="submit"><?php echo e($setting ? 'Perbarui' : 'Simpan'); ?> Pengaturan</button>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\bem\resources\views/dashboard/bem/settings/index.blade.php ENDPATH**/ ?>