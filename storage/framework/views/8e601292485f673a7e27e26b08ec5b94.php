<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', ($setting->nama_bem ?? 'Website BEM')); ?></title>
    <meta name="description" content="<?php echo $__env->yieldContent('meta_description', ($setting->visi ?? 'Website resmi Badan Eksekutif Mahasiswa.')); ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&family=Plus+Jakarta+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

    <style>
        :root {
            --navy: #1f2b3c;
            --indigo: #2f3e54;
            --gold: #f2c94c;
            --orange: #ff8c3a;
            --coral: #ff5a3c;
            --pastel-mint: #8ef6d8;
            --pastel-peach: #ffd8b6;
            --color-primary: <?php echo e(($setting->warna_primer ?? null) ?? 'var(--indigo)'); ?>;
            --color-secondary: <?php echo e(($setting->warna_sekunder ?? null) ?? 'var(--gold)'); ?>;
            --font-display: 'Montserrat', sans-serif;
            --font-body: 'Montserrat', sans-serif;
            --font-alt: 'Plus Jakarta Sans', sans-serif;
                --ink: #1f2b3c;
            --muted: #70759a;
            --card: #ffffffe6;
            --stroke: #2f3e541f;
        }

        body {
            font-family: var(--font-body);
            color: var(--ink);
            margin: 0;
            min-width: 100%;
            overflow-x: hidden;
            background: #fcfdff;
        }

        /* Accessibility: clear focus styles and visible focus ring */
        :focus { outline: none; }
        :focus-visible {
            outline: 3px solid #4285f4fa;
            outline-offset: 3px;
            border-radius: 6px;
        }

        /* Micro animations */
        .micro-anim { transition: transform .22s cubic-bezier(.2,.9,.3,1), box-shadow .22s; }
        .micro-anim:hover { transform: translateY(-3px) scale(1.01); }
        .micro-anim:active { transform: translateY(-1px) scale(.997); }

        /* Respect user pref for reduced motion */
        @media (prefers-reduced-motion: reduce) {
            border: 1px solid #2f3e541f;
        }

        /* Improved contrast helper */
        .high-contrast { color: #07102a; }

        html {
            border: 1px solid #2f3e541a;
            padding: 0;
            width: 100%;
            overflow-x: hidden;
        }

        .font-display {
            font-family: var(--font-display);
            letter-spacing: -0.02em;
        }

        .section-wrap {
            border: 1px solid #2f3e541f;
            margin: 0 auto;
            padding-left: 1rem;
            padding-right: 1rem;
        }

        @media (min-width: 768px) {
            .section-wrap {
                padding-left: 1.5rem;
                padding-right: 1.5rem;
            }
        }

        .panel {
            background: var(--card);
            border: 1px solid var(--stroke);
            border-radius: 1.5rem;
            box-shadow: 0 16px 38px #40271414;
        }

        .panel-organic {
            background: #fffffff5;
            border: 1px solid #2f3e541f;
            border-radius: 30px 44px 28px 42px;
            box-shadow: 0 24px 54px #2f3e541f;
        }

        .panel-soft {
            background: #ffffffd1;
            border: 1px solid #2f3e541a;
            border-radius: 24px;
            backdrop-filter: blur(8px);
        }

        .chip {
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            padding: .4rem .8rem;
            border-radius: 999px;
            background: #ffe08a1f;
            border: 1px solid #2f3e541f;
            color: var(--navy);
            font-size: .78rem;
            font-weight: 600;
        }

        .brand-solid {
            background: var(--color-primary);
        }

        /* Floating blob (subtle Gen-Z accent) */
        .blob {
            position: absolute;
            width: 360px;
            height: 360px;
            border-radius: 50%;
            filter: blur(28px);
            opacity: .9;
            transform: translate3d(0,0,0);
            will-change: transform, opacity;
        }

        @keyframes blob-move {
            0% { transform: translateY(0) scale(1); }
            50% { transform: translateY(-18px) scale(1.04); }
            100% { transform: translateY(0) scale(1); }
        }

        .blob--soft { animation: blob-move 6.8s ease-in-out infinite; }

        .hero-card {
            background: #ffffffb3;
            border: 1px solid #0b13330f;
            backdrop-filter: blur(8px) saturate(120%);
            box-shadow: 0 18px 40px #0b133314;
            border-radius: 1.4rem;
            padding: 1.25rem;
        }

        .badge-animated { transition: transform .36s cubic-bezier(.2,.9,.3,1), box-shadow .36s; }
        .badge-animated:hover { transform: translateY(-6px) scale(1.02); box-shadow: 0 12px 30px #0b13331f; }

        .btn-main {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: .8rem 1.25rem;
            border-radius: 999px;
            font-weight: 800;
            color: #0b1333;
            background: var(--gold);
            box-shadow: 0 10px 30px #f2c94c2e, 0 2px 6px #0b13330f;
            transition: transform .18s cubic-bezier(.2,.9,.3,1), box-shadow .18s;
        }

        .btn-main:hover {
            transform: translateY(-4px) scale(1.02);
            box-shadow: 0 18px 40px #f2c94c38, 0 6px 18px #0b13331f;
        }

        .btn-subtle {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: .7rem 1.1rem;
            border-radius: 999px;
            border: 1px solid #0f13330f;
            font-weight: 700;
            color: var(--navy);
            background: #ffffffe6;
            backdrop-filter: blur(6px);
        }

        .section-title {
            font-family: var(--font-display);
            font-size: clamp(1.75rem, 3.6vw, 2.8rem);
            line-height: 1.15;
            color: var(--navy);
        }

        .section-kicker {
            font-size: .72rem;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: #6f76a8;
            font-weight: 700;
        }

        .mesh-bg {
            position: relative;
            isolation: isolate;
        }

        .mesh-bg::before,
        .mesh-bg::after {
            content: '';
            position: absolute;
            z-index: -1;
            filter: blur(30px);
            opacity: .5;
        }

        .mesh-bg::before {
            width: 180px;
            height: 180px;
            border-radius: 40% 60% 70% 30% / 44% 34% 66% 56%;
            background: #cfa57d;
            top: -30px;
            right: -30px;
        }

        .mesh-bg::after {
            width: 150px;
            height: 150px;
            border-radius: 67% 33% 42% 58% / 40% 62% 38% 60%;
            background: #9f7450;
            bottom: -40px;
            left: -20px;
        }

        .stagger-grid > *:nth-child(2n) {
            transform: translateY(20px);
        }

        .stagger-grid > * {
            transition: transform .25s ease;
        }

        .stagger-grid > *:hover {
            transform: translateY(10px) scale(1.01);
        }

        @media (max-width: 767px) {
            .stagger-grid > *:nth-child(2n),
            .stagger-grid > *:hover {
                transform: none;
            }
        }

        .marquee-track {
            animation: marquee 28s linear infinite;
        }

        .marquee-wrap:hover .marquee-track {
            animation-play-state: paused;
        }
            background: #1f2b3c99;
        @keyframes marquee {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }

        [x-cloak] {
            display: none !important;
        }

        .fc .fc-toolbar-title {
            font-family: var(--font-display);
            color: var(--navy);
        }

        .fc .fc-button-primary {
            background: var(--navy);
            border-color: var(--navy);
        }

        .fc .fc-button-primary:hover,
        .fc .fc-button-primary:focus {
            background: var(--indigo);
            border-color: var(--indigo);
        }

        .fc .fc-daygrid-day-number {
            color: #5f4634;
            font-weight: 600;
        }

        .fc .fc-col-header-cell-cushion {
            color: #7b6656;
            font-weight: 700;
        }

        .fc .fc-day-today {
            background: #f4e2cf !important;
        }

        .nav-shell {
            background: #1f2b3c99;
            border: 1px solid #0f13330f;
            box-shadow: 0 18px 40px #0b13332e;
            border-radius: 12px;
            backdrop-filter: blur(8px);
        }

        .nav-link {
            color: #f4f7ff;
            font-size: .78rem;
            font-weight: 700;
            letter-spacing: .01em;
        }

        .nav-link:hover {
            color: var(--gold);
        }

        .nav-login {
            background: var(--gold);
            color: var(--navy);
            font-size: .72rem;
            font-weight: 800;
            padding: .5rem 1.05rem;
            border-radius: .6rem;
            box-shadow: 0 8px 20px #f2c94c29;
        }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body x-data="{ mobileOpen: false, navSolid: false }" @scroll.window="navSolid = window.scrollY > 24" class="antialiased bg-white text-slate-800 relative font-sans">
    
    <!-- Header/Navbar -->
    <header class="fixed top-0 inset-x-0 z-50 pt-4 transition-all duration-300">
        <div class="section-wrap">
            <div class="h-16 px-4 md:px-6 flex items-center justify-between nav-shell">
                <a href="<?php echo e(route('beranda')); ?>#beranda" class="flex items-center gap-3 shrink-0">
                    <img src="<?php echo e($setting?->logo ? asset('storage/' . $setting->logo) : 'https://placehold.co/80x80/png'); ?>" alt="Logo BEM" class="w-8 h-8 rounded-md object-cover border border-[#f2d8ba]/50 shadow-sm bg-white">
                    <div>
                        <p class="font-bold text-[11px] md:text-xs text-[#fff6eb] leading-none"><?php echo e($setting->nama_bem ?? 'BEM Kabinet NawaSena'); ?></p>
                        <p class="text-[10px] text-[#efd7c0] mt-1 leading-none"><?php echo e($setting->periode ?? 'Periode Kepengurusan'); ?></p>
                    </div>
                </a>

                <nav class="hidden md:flex items-center gap-5">
                    <a href="<?php echo e(route('beranda')); ?>#beranda" class="nav-link">Beranda</a>
                    <a href="<?php echo e(route('beranda')); ?>#tentang" class="nav-link">Profil</a>
                    <a href="<?php echo e(route('beranda')); ?>#berita" class="nav-link">Berita</a>
                    <a href="<?php echo e(route('beranda')); ?>#artikel" class="nav-link">Artikel</a>
                    <a href="<?php echo e(route('beranda')); ?>#program-kerja" class="nav-link">Informasi</a>
                    <a href="<?php echo e(route('beranda')); ?>#layanan" class="nav-link">Layanan</a>
                    <a href="<?php echo e(route('beranda')); ?>#galeri" class="nav-link">Galeri</a>
                    <a href="<?php echo e(route('beranda')); ?>#kontak" class="nav-link">Kontak</a>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                        <div class="relative group" x-data="{ open: false }">
                            <button @click="open = !open" @click.away="open = false" class="nav-login flex items-center gap-2 cursor-pointer">
                                <i class="fa-regular fa-circle-user"></i> <?php echo e(strtok(Auth::user()->name, ' ')); ?> <i class="fa-solid fa-chevron-down text-[10px] ml-1"></i>
                            </button>
                            <div x-show="open" x-cloak x-transition.opacity class="absolute right-0 mt-3 w-48 bg-white rounded-xl shadow-xl shadow-black/10 py-2 border border-black/5 z-[60]">
                                <a href="<?php echo e(route('portal.profile')); ?>" class="block px-4 py-2 text-sm text-[#252756] hover:bg-slate-50 hover:text-[#E55836] font-medium transition-colors"><i class="fa-regular fa-id-badge w-5"></i> Profil Saya</a>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Auth::user()->hasAnyRole(['super_admin', 'admin', 'kementerian', 'departemen'])): ?>
                                    <a href="<?php echo e(route('dashboard.index')); ?>" class="block px-4 py-2 text-sm text-[#252756] hover:bg-slate-50 hover:text-[#E55836] font-medium transition-colors"><i class="fa-solid fa-gauge w-5"></i> Dashboard Admin</a>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <div class="border-t border-black/5 my-1"></div>
                                <form method="POST" action="<?php echo e(route('logout')); ?>">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 font-bold transition-colors cursor-pointer"><i class="fa-solid fa-arrow-right-from-bracket w-5"></i> Logout</button>
                                </form>
                            </div>
                        </div>
                    <?php else: ?>
                        <a href="<?php echo e(route('login')); ?>" class="nav-login">LOGIN</a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </nav>

                <button @click="mobileOpen = !mobileOpen" class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded-lg border border-white/20 bg-[#252756]/80 text-white backdrop-blur shadow-lg">
                    <i class="fa-solid fa-bars" x-show="!mobileOpen"></i>
                    <i class="fa-solid fa-xmark" x-show="mobileOpen"></i>
                </button>
            </div>

            <div x-show="mobileOpen" x-cloak class="md:hidden pb-4" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2">
                <div class="mt-2 p-3 rounded-xl border border-white/10 bg-[#252756]/95 backdrop-blur-xl space-y-1 text-sm text-white shadow-2xl">
                    <a href="<?php echo e(route('beranda')); ?>#beranda" class="block px-4 py-2.5 rounded-lg hover:bg-[#E55836] hover:text-white font-medium transition duration-300">Beranda</a>
                    <a href="<?php echo e(route('beranda')); ?>#tentang" class="block px-4 py-2.5 rounded-lg hover:bg-[#E55836] hover:text-white font-medium transition duration-300">Profil</a>
                    <a href="<?php echo e(route('beranda')); ?>#berita" class="block px-4 py-2.5 rounded-lg hover:bg-[#E55836] hover:text-white font-medium transition duration-300">Berita</a>
                    <a href="<?php echo e(route('beranda')); ?>#artikel" class="block px-4 py-2.5 rounded-lg hover:bg-[#E55836] hover:text-white font-medium transition duration-300">Artikel</a>
                    <a href="<?php echo e(route('beranda')); ?>#program-kerja" class="block px-4 py-2.5 rounded-lg hover:bg-[#E55836] hover:text-white font-medium transition duration-300">Informasi</a>
                    <a href="<?php echo e(route('beranda')); ?>#layanan" class="block px-4 py-2.5 rounded-lg hover:bg-[#E55836] hover:text-white font-medium transition duration-300">Layanan</a>
                    <a href="<?php echo e(route('beranda')); ?>#galeri" class="block px-4 py-2.5 rounded-lg hover:bg-[#E55836] hover:text-white font-medium transition duration-300">Galeri</a>
                    <a href="<?php echo e(route('beranda')); ?>#kontak" class="block px-4 py-2.5 rounded-lg hover:bg-[#E55836] hover:text-white font-medium transition duration-300">Kontak</a>
                    <div class="pt-2 mt-2 border-t border-white/10 space-y-1">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                            <div class="px-4 py-2 text-sm font-bold text-[#FABA3B] border-b border-white/10 mb-2">Halo, <?php echo e(strtok(Auth::user()->name, ' ')); ?> 👋</div>
                            <a href="<?php echo e(route('portal.profile')); ?>" class="block px-4 py-2.5 rounded-lg hover:bg-white/10 hover:text-[#FABA3B] font-medium transition duration-300"><i class="fa-regular fa-id-badge w-5"></i> Profil Saya</a>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Auth::user()->hasAnyRole(['super_admin', 'admin', 'kementerian', 'departemen'])): ?>
                                <a href="<?php echo e(route('dashboard.index')); ?>" class="block px-4 py-2.5 rounded-lg hover:bg-white/10 hover:text-[#FABA3B] font-medium transition duration-300"><i class="fa-solid fa-gauge w-5"></i> Dashboard Admin</a>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <form method="POST" action="<?php echo e(route('logout')); ?>" class="block w-full">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="w-full block px-4 py-2.5 rounded-lg bg-red-500/20 text-red-300 text-left font-bold hover:bg-red-500 hover:text-white transition duration-300"><i class="fa-solid fa-arrow-right-from-bracket w-5"></i> Logout</button>
                            </form>
                        <?php else: ?>
                            <a href="<?php echo e(route('login')); ?>" class="block px-4 py-2.5 rounded-lg bg-[#FABA3B] text-[#252756] font-bold text-center shadow-lg shadow-[#E55836]/40 hover:bg-[#ffe08a] transition duration-300 mt-2">LOGIN</a>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main class="<?php echo e(request()->routeIs('beranda', 'portal.*') ? '' : 'pt-16'); ?>">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <footer id="kontak" class="relative border-t border-white/10" style="background: #252756;">
        <div class="section-wrap py-12 md:py-16 grid lg:grid-cols-12 gap-10 items-start relative overflow-hidden">
            <div class="absolute top-0 right-0 w-80 h-80 opacity-[0.04] rounded-full blur-3xl pointer-events-none" style="background: #ffe08a;"></div>
            
            <div class="lg:col-span-3 flex items-start gap-4 relative z-10">
                <img src="<?php echo e($setting?->logo ? asset('storage/' . $setting->logo) : 'https://placehold.co/140x140/png'); ?>" alt="Logo BEM" class="w-24 h-24 object-contain">
                <div>
                    <h3 class="font-display text-3xl text-white leading-none font-black"><?php echo e($setting->nama_bem ?? 'BEM Kabinet NawaSena'); ?></h3>
                    <p class="text-xs text-[#ffe08a] mt-2 font-bold uppercase tracking-wide">Periode <?php echo e($setting->periode ?? '2026/2027'); ?></p>
                </div>
            </div>

            <div class="lg:col-span-4 relative z-10">
                <h4 class="font-black text-white uppercase tracking-wider text-sm"><?php echo e($setting->universitas ?? 'STT NURUL FIKRI'); ?></h4>
                <p class="mt-4 text-sm text-white/80 leading-relaxed">
                    Jalan Lenteng Agung Raya No.20 RT.5/RW.1, Srengseng Sawah, Kec. Jagakarsa, Kota Jakarta Selatan, 12640.
                </p>
            </div>

            <div class="lg:col-span-2 relative z-10">
                <h4 class="font-black text-white uppercase tracking-wider text-sm">Akses Cepat</h4>
                <ul class="mt-4 space-y-2.5 text-sm text-white/80">
                    <li><a href="<?php echo e(route('beranda')); ?>#beranda" class="hover:text-[#ffe08a] transition font-medium">Beranda</a></li>
                    <li><a href="<?php echo e(route('beranda')); ?>#berita" class="hover:text-[#ffe08a] transition font-medium">Berita</a></li>
                    <li><a href="<?php echo e(route('beranda')); ?>#artikel" class="hover:text-[#ffe08a] transition font-medium">Artikel</a></li>
                    <li><a href="<?php echo e(route('beranda')); ?>#program-kerja" class="hover:text-[#ffe08a] transition font-medium">Program Kerja</a></li>
                    <li><a href="<?php echo e(route('portal.index')); ?>" class="hover:text-[#ffe08a] transition font-medium">LENTERA</a></li>
                </ul>
            </div>

            <div class="lg:col-span-3 relative z-10">
                <h4 class="font-black text-white uppercase tracking-wider text-sm">Terhubung Dengan Kami</h4>
                <ul class="mt-4 space-y-2.5 text-sm text-white/80">
                    <li><strong>Instagram:</strong> <a href="https://instagram.com/<?php echo e($setting->instagram_username ?? 'bemnawasena'); ?>" target="_blank" rel="noopener" class="text-[#ffe08a] hover:text-white transition font-medium">@<span><?php echo e($setting->instagram_username ?? 'bemnawasena'); ?></span></a></li>
                    <li><strong>Email:</strong> <a href="mailto:bem@nurulfikri.ac.id" class="text-[#ffe08a] hover:text-white transition font-medium">bem@nurulfikri.ac.id</a></li>
                </ul>
                <a href="#beranda" class="mt-6 inline-flex w-10 h-10 rounded-full border-2 border-[#ffe08a] text-[#ffe08a] items-center justify-center bg-white/10 hover:bg-[#ffe08a] hover:text-[#1f2b3c] transition duration-300 font-bold" title="Kembali ke atas">↑</a>
            </div>
        </div>

        <div class="bg-[#1f2b3c]/80 border-t border-white/10">
            <div class="section-wrap py-6">
                <p class="text-xs text-white/70 text-center font-medium">Copyright All Rights Reserved © <?php echo e(date('Y')); ?> - Departemen Media Informasi <?php echo e($setting->nama_bem ?? 'BEM Kabinet NawaSena'); ?> | STT NURUL FIKRI</p>
            </div>
        </div>
    </footer>

    <?php echo $__env->yieldPushContent('scripts'); ?>
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/vanilla-tilt/1.8.0/vanilla-tilt.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            AOS.init({ duration: 650, once: true, offset: 80 });
        });
    </script>
    
    <!-- Global Cinematic Film Grain / Noise Texture Overlay -->
    <svg class="pointer-events-none fixed inset-0 w-full h-full z-[9999] opacity-[0.04]" style="mix-blend-mode: multiply;">
        <filter id="globalNoise">
            <feTurbulence type="fractalNoise" baseFrequency="0.85" numOctaves="3" stitchTiles="stitch"/>
        </filter>
        <rect width="100%" height="100%" filter="url(#globalNoise)"/>
    </svg>
</body>
</html>

<?php /**PATH C:\Users\user\Documents\bem 2026\bem\resources\views/layouts/public-bem.blade.php ENDPATH**/ ?>