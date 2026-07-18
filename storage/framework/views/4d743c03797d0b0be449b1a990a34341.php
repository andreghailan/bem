
<?php $__env->startSection('title', 'Proyek'); ?>
<?php $__env->startSection('page-title', 'Daftar Proyek'); ?>

<?php $__env->startSection('content'); ?>
<div class="flex items-center justify-between mb-6">
    <p class="text-gray-500 text-sm"><?php echo e($projects->total()); ?> proyek</p>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if (\Illuminate\Support\Facades\Blade::check('hasrole', 'super_admin|admin|kementerian|departemen')): ?>
    <a href="<?php echo e(route('dashboard.projects.create')); ?>" class="btn-primary">
        <i class="fa-solid fa-plus"></i>
        Buat Proyek
    </a>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
    <a href="<?php echo e(route('dashboard.projects.show', $project)); ?>" class="block bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-5 hover:shadow-md transition-all group">
        <div class="flex items-start justify-between mb-3">
            <div class="flex-1 min-w-0">
                <h3 class="font-semibold text-gray-900 dark:text-white truncate group-hover:text-indigo-600 transition-colors"><?php echo e($project->name); ?></h3>
                <p class="text-xs text-gray-400 mt-0.5"><?php echo e($project->departemen->name ?? ''); ?></p>
            </div>
            <span class="shrink-0 ml-2 text-xs px-2 py-0.5 rounded-full
                <?php if($project->status === 'active'): ?> bg-emerald-100 text-emerald-700
                <?php elseif($project->status === 'on_hold'): ?> bg-yellow-100 text-yellow-700
                <?php elseif($project->status === 'completed'): ?> bg-blue-100 text-blue-700
                <?php else: ?> bg-red-100 text-red-700 <?php endif; ?>">
                <?php echo e(ucfirst(str_replace('_', ' ', $project->status))); ?>

            </span>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($project->description): ?>
            <p class="text-sm text-gray-500 line-clamp-2 mb-3"><?php echo e($project->description); ?></p>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <div class="flex items-center gap-3 text-xs text-gray-400">
            <span class="flex items-center gap-1">
                <i class="fa-solid fa-briefcase"></i>
                <?php echo e($project->tasks_count); ?> task
            </span>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($project->end_date): ?>
            <span class="flex items-center gap-1 <?php echo e($project->end_date->isPast() && $project->status !== 'completed' ? 'text-red-400' : ''); ?>">
                <i class="fa-solid fa-calendar"></i>
                <?php echo e($project->end_date->format('d M Y')); ?>

            </span>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <span class="ml-auto"><?php echo e($project->created_at->diffForHumans()); ?></span>
        </div>
    </a>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
    <div class="col-span-3 py-16 text-center text-gray-400">
        <i class="fa-solid fa-briefcase"></i>
        <p class="text-sm">Belum ada proyek. <a href="<?php echo e(route('dashboard.projects.create')); ?>" class="text-indigo-600">Buat sekarang â†’</a></p>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<div class="mt-4"><?php echo e($projects->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\user\Documents\bem 2026\bem\resources\views/dashboard/projects/index.blade.php ENDPATH**/ ?>