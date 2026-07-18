<!DOCTYPE html>
<html lang="id" x-data="{ darkMode: localStorage.getItem('darkMode') === 'true', sidebarOpen: true }" 
      x-init="$watch('darkMode', v => localStorage.setItem('darkMode', v))"
      :class="{ 'dark': darkMode }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Dashboard'); ?> â€” BEM System</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>

    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-100 font-sans antialiased">

<div class="flex h-screen overflow-hidden">
    <!-- Sidebar -->
    <aside x-show="sidebarOpen" class="w-64 bg-white dark:bg-gray-800 shadow-lg flex-shrink-0 flex flex-col border-r border-gray-200 dark:border-gray-700 transition-all duration-300">
        <!-- Logo -->
        <div class="h-16 flex items-center px-6 border-b border-gray-200 dark:border-gray-700">
            <a href="<?php echo e(route('dashboard.index')); ?>" class="flex items-center gap-3">
                <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                </div>
                <span class="font-bold text-gray-900 dark:text-white text-lg">BEM 2026</span>
            </a>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 px-4 py-4 overflow-y-auto space-y-1">
            <!-- Dashboard -->
            <a href="<?php echo e(route('dashboard.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('dashboard.index') ? 'active' : ''); ?>">
                <i class="fa-solid fa-house"></i>
                <span>Dashboard</span>
            </a>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if (\Illuminate\Support\Facades\Blade::check('hasrole', 'super_admin|admin')): ?>
            <!-- Admin Section -->
            <div class="pt-3 pb-1">
                <p class="px-3 text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider">Manajemen</p>
            </div>
            <a href="<?php echo e(route('dashboard.kementerian.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('dashboard.kementerian.*') ? 'active' : ''); ?>">
                <i class="fa-solid fa-building-columns"></i>
                <span>Kementerian</span>
            </a>
            <a href="<?php echo e(route('dashboard.departemen.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('dashboard.departemen.*') ? 'active' : ''); ?>">
                <i class="fa-solid fa-users"></i>
                <span>Departemen</span>
            </a>
            <a href="<?php echo e(route('dashboard.users.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('dashboard.users.*') ? 'active' : ''); ?>">
                <i class="fa-solid fa-users-gear"></i>
                <span>Pengguna</span>
            </a>
            <a href="<?php echo e(route('dashboard.aspirasi.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('dashboard.aspirasi.*') ? 'active' : ''); ?>">
                <i class="fa-solid fa-bullhorn"></i>
                <span>Aspirasi Publik</span>
                <?php $pendingCount = \App\Models\Aspirasi::where('status','pending')->count(); ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pendingCount > 0): ?>
                    <span class="ml-auto bg-red-500 text-white text-xs rounded-full px-2 py-0.5"><?php echo e($pendingCount); ?></span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </a>
            <a href="<?php echo e(route('dashboard.lpj.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('dashboard.lpj.*') ? 'active' : ''); ?>">
                <i class="fa-solid fa-file-invoice"></i>
                <span>LPJ</span>
            </a>

            <div class="pt-3 pb-1">
                <p class="px-3 text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider">Website BEM</p>
            </div>
            <a href="<?php echo e(route('dashboard.bem-settings.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('dashboard.bem-settings.*') ? 'active' : ''); ?>">
                <span>Pengaturan BEM</span>
            </a>
            <a href="<?php echo e(route('dashboard.nilai-utama.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('dashboard.nilai-utama.*') ? 'active' : ''); ?>">
                <span>Nilai Utama</span>
            </a>
            <a href="<?php echo e(route('dashboard.program-kerja.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('dashboard.program-kerja.*') ? 'active' : ''); ?>">
                <span>Program Kerja</span>
            </a>
            <a href="<?php echo e(route('dashboard.anggota.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('dashboard.anggota.*') ? 'active' : ''); ?>">
                <span>Anggota</span>
            </a>
            <a href="<?php echo e(route('dashboard.layanan.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('dashboard.layanan.*') ? 'active' : ''); ?>">
                <span>Layanan</span>
            </a>
            <a href="<?php echo e(route('dashboard.artikel-admin.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('dashboard.artikel-admin.*') ? 'active' : ''); ?>">
                <span>Artikel & Berita</span>
            </a>
            <a href="<?php echo e(route('dashboard.galeri.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('dashboard.galeri.*') ? 'active' : ''); ?>">
                <span>Galeri</span>
            </a>
            <a href="<?php echo e(route('dashboard.instagram-posts.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('dashboard.instagram-posts.*') ? 'active' : ''); ?>">
                <span>Instagram Posts</span>
            </a>
            <a href="<?php echo e(route('dashboard.kalender.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('dashboard.kalender.*') ? 'active' : ''); ?>">
                <span>Kalender Kegiatan</span>
            </a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if (\Illuminate\Support\Facades\Blade::check('hasrole', 'kementerian|departemen')): ?>
            <div class="pt-3 pb-1">
                <p class="px-3 text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider">Proyek</p>
            </div>
            <a href="<?php echo e(route('dashboard.projects.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('dashboard.projects.*') && !request()->routeIs('dashboard.projects.show') ? 'active' : ''); ?>">
                <i class="fa-solid fa-briefcase"></i>
                <span>Proyek</span>
            </a>
            <a href="<?php echo e(route('dashboard.lpj.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('dashboard.lpj.*') ? 'active' : ''); ?>">
                <i class="fa-solid fa-file-invoice"></i>
                <span>LPJ</span>
            </a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if (\Illuminate\Support\Facades\Blade::check('hasrole', 'kementerian')): ?>
            <a href="<?php echo e(route('dashboard.departemen.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('dashboard.departemen.*') ? 'active' : ''); ?>">
                <i class="fa-solid fa-users"></i>
                <span>Departemen Saya</span>
            </a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </nav>

        <!-- User info at bottom -->
        <div class="border-t border-gray-200 dark:border-gray-700 p-4">
            <div class="flex items-center gap-3" x-data="{ open: false }">
                <img src="<?php echo e(auth()->user()->avatar_url); ?>" alt="avatar" class="w-9 h-9 rounded-full object-cover">
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-900 dark:text-white truncate"><?php echo e(auth()->user()->name); ?></p>
                    <p class="text-xs text-gray-500 dark:text-gray-400 capitalize"><?php echo e(auth()->user()->getRoleNames()->first() ?? ''); ?></p>
                </div>
                <div class="relative">
                    <button @click="open = !open" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                        <i class="fa-solid fa-ellipsis-vertical"></i>
                    </button>
                    <div x-show="open" @click.away="open = false" class="absolute bottom-8 right-0 w-48 bg-white dark:bg-gray-700 rounded-lg shadow-lg border border-gray-200 dark:border-gray-600 py-1 z-50">
                        <a href="<?php echo e(route('portal.index')); ?>" target="_blank" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-600">
                            <i class="fa-solid fa-arrow-up-right-from-square"></i>
                            Portal Publik
                        </a>
                        <form method="POST" action="<?php echo e(route('logout')); ?>">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="w-full flex items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20">
                                <i class="fa-solid fa-right-from-bracket"></i>
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main content -->
    <div class="flex-1 flex flex-col overflow-hidden">
        <!-- Top bar -->
        <header class="h-16 bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 flex items-center px-6 gap-4">
            <button @click="sidebarOpen = !sidebarOpen" class="text-gray-500 hover:text-gray-700 dark:hover:text-gray-300">
                <i class="fa-solid fa-bars"></i>
            </button>

            <div class="flex-1">
                <h1 class="text-lg font-semibold text-gray-900 dark:text-white"><?php echo $__env->yieldContent('page-title', 'Dashboard'); ?></h1>
            </div>

            <div class="flex items-center gap-3">
                <!-- Dark mode toggle -->
                <button @click="darkMode = !darkMode" class="p-2 text-gray-500 hover:text-gray-700 dark:hover:text-gray-300 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">
                    <i class="fa-solid fa-moon"></i>
                    <i class="fa-solid fa-sun"></i>
                </button>

                <!-- Notifications -->
                <div class="relative" x-data="{ notifOpen: false }">
                    <button @click="notifOpen = !notifOpen" class="relative p-2 text-gray-500 hover:text-gray-700 dark:hover:text-gray-300 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">
                        <i class="fa-solid fa-bell"></i>
                        <?php $unread = auth()->user()->unreadNotifications->count(); ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($unread > 0): ?>
                            <span class="absolute top-1 right-1 w-4 h-4 bg-red-500 text-white text-xs rounded-full flex items-center justify-center"><?php echo e($unread); ?></span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </button>
                    <div x-show="notifOpen" @click.away="notifOpen = false" class="absolute right-0 top-12 w-80 bg-white dark:bg-gray-800 rounded-xl shadow-xl border border-gray-200 dark:border-gray-700 z-50 overflow-hidden">
                        <div class="px-4 py-3 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center">
                            <h3 class="font-semibold text-gray-900 dark:text-white">Notifikasi</h3>
                        </div>
                        <div class="max-h-72 overflow-y-auto">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = auth()->user()->notifications->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notif): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                <div class="px-4 py-3 hover:bg-gray-50 dark:hover:bg-gray-700 border-b border-gray-100 dark:border-gray-700 last:border-0 <?php echo e($notif->read_at ? 'opacity-60' : ''); ?>">
                                    <p class="text-sm text-gray-800 dark:text-gray-200"><?php echo e($notif->data['message'] ?? '-'); ?></p>
                                    <p class="text-xs text-gray-400 mt-1"><?php echo e($notif->created_at->diffForHumans()); ?></p>
                                </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                <div class="px-4 py-6 text-center text-sm text-gray-400">Tidak ada notifikasi</div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>
                </div>

                <img src="<?php echo e(auth()->user()->avatar_url); ?>" alt="avatar" class="w-9 h-9 rounded-full object-cover border-2 border-indigo-200">
            </div>
        </header>

        <!-- Page content -->
        <main class="flex-1 overflow-y-auto p-6">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                     class="mb-4 px-4 py-3 bg-green-50 border border-green-200 text-green-700 rounded-lg flex items-center gap-2">
                    <i class="fa-solid fa-circle-check"></i>
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
                <div class="mb-4 px-4 py-3 bg-red-50 border border-red-200 text-red-700 rounded-lg">
                    <ul class="list-disc list-inside text-sm space-y-1">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                            <li><?php echo e($error); ?></li>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </ul>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>
</div>

<?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(); ?>

<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\user\Documents\bem 2026\bem\resources\views/layouts/app.blade.php ENDPATH**/ ?>