<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Beranda'); ?> &mdash; <?php echo e($setting->nama_bem ?? 'Website BEM'); ?></title>
    <meta name="description" content="<?php echo $__env->yieldContent('meta_description', \Illuminate\Support\Str::limit(strip_tags($setting->visi ?? 'Website resmi Badan Eksekutif Mahasiswa.'), 152)); ?>">
    <meta name="theme-color" content="#252756">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="<?php echo e($setting->nama_bem ?? 'Website BEM'); ?>">
    <meta property="og:title" content="<?php echo $__env->yieldContent('title', 'Beranda'); ?> &mdash; <?php echo e($setting->nama_bem ?? 'Website BEM'); ?>">
    <meta property="og:description" content="<?php echo $__env->yieldContent('meta_description', \Illuminate\Support\Str::limit(strip_tags($setting->visi ?? 'Website resmi Badan Eksekutif Mahasiswa.'), 152)); ?>">
    <meta property="og:url" content="<?php echo e(request()->url()); ?>">
    <meta property="og:image" content="<?php echo e($setting?->logo ? asset('storage/' . $setting->logo) : asset('favicon.ico')); ?>">
    <meta property="og:image:alt" content="Logo <?php echo e($setting->nama_bem ?? 'Badan Eksekutif Mahasiswa'); ?>">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="<?php echo $__env->yieldContent('title', 'Beranda'); ?> &mdash; <?php echo e($setting->nama_bem ?? 'Website BEM'); ?>">
    <meta name="twitter:description" content="<?php echo $__env->yieldContent('meta_description', \Illuminate\Support\Str::limit(strip_tags($setting->visi ?? 'Website resmi Badan Eksekutif Mahasiswa.'), 152)); ?>">
    <link rel="icon" href="<?php echo e(asset('favicon.ico')); ?>" sizes="any">
    <?php echo $__env->yieldPushContent('meta'); ?>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

    <style>
        :root {
            --navy: var(--color-brand-900);
            --indigo: var(--color-brand-800);
            --gold: var(--color-gold-500);
            --orange: var(--color-coral-400);
            --coral: var(--color-coral-500);
            --pastel-mint: #8ef6d8;
            --pastel-peach: #ffd8b6;
            --color-primary: <?php echo e($setting->warna_primer ?? 'var(--color-brand-800)'); ?>;
            --color-secondary: <?php echo e($setting->warna_sekunder ?? 'var(--color-gold-500)'); ?>;
            --ink: var(--color-neutral-900);
            --muted: var(--color-neutral-600);
            --card: rgb(255 255 255 / 92%);
            --stroke: var(--color-neutral-200);
        }

        body {
            font-family: var(--font-sans);
            color: var(--ink);
            margin: 0;
            background: var(--surface-page);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            text-rendering: optimizeLegibility;
        }

        /* Micro animations */
        .micro-anim { transition: transform .22s cubic-bezier(.2,.9,.3,1), box-shadow .22s; }
        .micro-anim:hover { transform: translateY(-3px) scale(1.01); }
        .micro-anim:active { transform: translateY(-1px) scale(.997); }
        .gallery-tile { transition: transform 220ms var(--ease-standard), box-shadow 220ms var(--ease-standard); }
        @media (hover: hover) and (prefers-reduced-motion: no-preference) {
            .gallery-tile:hover { transform: translateY(-3px); }
        }

        /* Improved contrast helper */
        .high-contrast { color: #07102a; }

        html {
            padding: 0;
            width: 100%;
            scroll-behavior: smooth;
            scroll-padding-top: 6rem;
        }

        main section[id],
        footer[id] {
            scroll-margin-top: 6rem;
        }

        main {
            overflow-x: clip;
        }

        main section h2.font-display:not(#hero-heading):not(.section-title) {
            font-size: clamp(2.25rem, 5vw, 4.5rem);
            line-height: 1.15;
            font-weight: 700;
        }

        main h1.font-display {
            font-weight: 700;
            line-height: 1.15;
        }

        main article h2,
        main article h3 {
            font-weight: 600 !important;
            line-height: 1.3;
        }

        main p:not(.section-kicker) {
            font-weight: 400;
            line-height: 1.7;
        }

        .font-display {
            font-family: var(--font-display);
            letter-spacing: -0.02em;
            text-wrap: balance;
        }

        p,
        li,
        dd,
        dt {
            text-wrap: pretty;
        }

        .section-wrap {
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
            background: rgb(21 22 48 / 72%);
            border: 1px solid rgb(255 255 255 / 12%);
            box-shadow: 0 12px 32px rgb(21 22 48 / 18%);
            border-radius: 1.25rem;
            backdrop-filter: blur(16px) saturate(140%);
            transition: background-color 220ms ease, box-shadow 220ms ease, border-color 220ms ease;
        }

        .nav-shell--solid {
            background: rgb(21 22 48 / 96%);
            border-color: rgb(255 255 255 / 18%);
            box-shadow: 0 16px 38px rgb(21 22 48 / 24%);
        }

        .nav-link {
            position: relative;
            display: inline-flex;
            min-height: 44px;
            align-items: center;
            color: rgb(255 255 255 / 78%);
            font-size: .76rem;
            font-weight: 700;
            letter-spacing: .01em;
            transition: color 180ms ease;
        }

        .nav-link::after {
            position: absolute;
            right: 0;
            bottom: 5px;
            left: 0;
            height: 2px;
            border-radius: 999px;
            background: var(--gold);
            content: '';
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 180ms ease;
        }

        .nav-link:hover,
        .nav-link.is-active {
            color: #ffffff;
        }

        .nav-link:hover::after,
        .nav-link.is-active::after {
            transform: scaleX(1);
        }

        .nav-login {
            display: inline-flex;
            min-height: 44px;
            align-items: center;
            justify-content: center;
            background: var(--gold);
            color: var(--navy);
            font-size: .72rem;
            font-weight: 800;
            padding: .5rem 1.05rem;
            border-radius: .75rem;
            box-shadow: 0 8px 20px rgb(250 186 59 / 16%);
            transition: transform 180ms ease, background-color 180ms ease;
        }

        .nav-login:hover {
            background: var(--color-gold-300);
            transform: translateY(-1px);
        }

        .skip-link {
            position: fixed;
            top: .75rem;
            left: .75rem;
            z-index: 100;
            transform: translateY(-160%);
            border-radius: .75rem;
            background: white;
            color: var(--navy);
            padding: .75rem 1rem;
            font-weight: 700;
            box-shadow: 0 8px 24px rgb(21 22 48 / 18%);
        }

        .skip-link:focus {
            transform: translateY(0);
        }

        @media (max-width: 1023px) {
            .nav-shell {
                border-radius: 1rem;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .marquee-track,
            .parallax > use,
            .blob--soft {
                animation: none !important;
            }

            .stagger-grid > * {
                transform: none !important;
                transition: none !important;
            }
        }

    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="antialiased bg-white text-neutral-900 relative font-sans">
    <a href="#main-content" class="skip-link">Lewati ke konten utama</a>
    
    <!-- Header/Navbar -->
    <header class="fixed top-0 inset-x-0 z-50 pt-3 transition-all duration-300">
        <div class="section-wrap">
            <div class="h-16 px-4 md:px-6 flex items-center justify-between nav-shell">
                <a href="<?php echo e(route('beranda')); ?>#beranda" class="flex items-center gap-3 shrink-0">
                    <img src="<?php echo e($setting?->logo ? asset('storage/' . $setting->logo) : asset('bem.png')); ?>" alt="Logo BEM" class="w-10 h-10 rounded-xl object-contain border border-white/20 shadow-sm bg-white p-1">
                    <div>
                        <p class="font-bold text-[11px] md:text-xs text-[#fff6eb] leading-none"><?php echo e($setting->nama_bem ?? 'BEM Kabinet NawaSena'); ?></p>
                        <p class="text-[10px] text-[#efd7c0] mt-1 leading-none"><?php echo e($setting->periode ?? 'Periode Kepengurusan'); ?></p>
                    </div>
                </a>

                <nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-4">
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
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 font-bold transition-colors cursor-pointer"><i class="fa-solid fa-arrow-right-from-bracket w-5"></i> Keluar</button>
                                </form>
                            </div>
                        </div>
                    <?php else: ?>
                        <a href="<?php echo e(route('login')); ?>" class="nav-login">Masuk</a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </nav>

                <button id="mobile-nav-toggle" type="button" aria-expanded="false" aria-label="Buka navigasi" aria-controls="mobile-nav" class="lg:hidden inline-flex items-center justify-center w-11 h-11 rounded-xl border border-white/20 bg-[#252756]/80 text-white backdrop-blur shadow-lg">
                    <i class="fa-solid fa-bars" aria-hidden="true"></i>
                    <i class="fa-solid fa-xmark" aria-hidden="true" hidden></i>
                </button>
            </div>

            <div id="mobile-nav" hidden class="lg:hidden pb-4">
                <nav aria-label="Navigasi mobile" class="mt-2 p-3 rounded-2xl border border-white/10 bg-[#252756]/95 backdrop-blur-xl space-y-1 text-sm text-white shadow-2xl">
                    <a href="<?php echo e(route('beranda')); ?>#beranda" class="block px-4 py-3 rounded-lg hover:bg-white/10 hover:text-[#FABA3B] font-medium transition duration-300">Beranda</a>
                    <a href="<?php echo e(route('beranda')); ?>#tentang" class="block px-4 py-3 rounded-lg hover:bg-white/10 hover:text-[#FABA3B] font-medium transition duration-300">Profil</a>
                    <a href="<?php echo e(route('beranda')); ?>#berita" class="block px-4 py-3 rounded-lg hover:bg-white/10 hover:text-[#FABA3B] font-medium transition duration-300">Berita</a>
                    <a href="<?php echo e(route('beranda')); ?>#artikel" class="block px-4 py-3 rounded-lg hover:bg-white/10 hover:text-[#FABA3B] font-medium transition duration-300">Artikel</a>
                    <a href="<?php echo e(route('beranda')); ?>#program-kerja" class="block px-4 py-3 rounded-lg hover:bg-white/10 hover:text-[#FABA3B] font-medium transition duration-300">Informasi</a>
                    <a href="<?php echo e(route('beranda')); ?>#layanan" class="block px-4 py-3 rounded-lg hover:bg-white/10 hover:text-[#FABA3B] font-medium transition duration-300">Layanan</a>
                    <a href="<?php echo e(route('beranda')); ?>#galeri" class="block px-4 py-3 rounded-lg hover:bg-white/10 hover:text-[#FABA3B] font-medium transition duration-300">Galeri</a>
                    <a href="<?php echo e(route('beranda')); ?>#kontak" class="block px-4 py-3 rounded-lg hover:bg-white/10 hover:text-[#FABA3B] font-medium transition duration-300">Kontak</a>
                    <div class="pt-2 mt-2 border-t border-white/10 space-y-1">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                            <div class="px-4 py-2 text-sm font-bold text-[#FABA3B] border-b border-white/10 mb-2">Halo, <?php echo e(strtok(Auth::user()->name, ' ')); ?></div>
                            <a href="<?php echo e(route('portal.profile')); ?>" class="block px-4 py-2.5 rounded-lg hover:bg-white/10 hover:text-[#FABA3B] font-medium transition duration-300"><i class="fa-regular fa-id-badge w-5"></i> Profil Saya</a>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Auth::user()->hasAnyRole(['super_admin', 'admin', 'kementerian', 'departemen'])): ?>
                                <a href="<?php echo e(route('dashboard.index')); ?>" class="block px-4 py-2.5 rounded-lg hover:bg-white/10 hover:text-[#FABA3B] font-medium transition duration-300"><i class="fa-solid fa-gauge w-5"></i> Dashboard Admin</a>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <form method="POST" action="<?php echo e(route('logout')); ?>" class="block w-full">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="w-full block px-4 py-2.5 rounded-lg bg-red-500/20 text-red-300 text-left font-bold hover:bg-red-500 hover:text-white transition duration-300"><i class="fa-solid fa-arrow-right-from-bracket w-5"></i> Logout</button>
                            </form>
                        <?php else: ?>
                            <a href="<?php echo e(route('login')); ?>" class="block px-4 py-2.5 rounded-lg bg-[#FABA3B] text-[#252756] font-bold text-center shadow-lg shadow-[#E55836]/40 hover:bg-[#ffe08a] transition duration-300 mt-2">Masuk</a>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </nav>
            </div>
        </div>
    </header>

    <main id="main-content" class="<?php echo e(request()->routeIs('beranda', 'portal.*') ? '' : 'pt-16'); ?>">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <footer id="kontak" class="relative border-t border-white/10" style="background: var(--color-brand-800);">
        <div class="section-wrap py-12 md:py-16 grid lg:grid-cols-12 gap-10 items-start relative overflow-hidden">
            <div class="absolute top-0 right-0 w-80 h-80 opacity-[0.04] rounded-full blur-3xl pointer-events-none" style="background: #ffe08a;"></div>
            
            <div class="lg:col-span-3 flex items-start gap-4 relative z-10">
                <img src="<?php echo e($setting?->logo ? asset('storage/' . $setting->logo) : 'https://placehold.co/140x140/png'); ?>" alt="Logo BEM" loading="lazy" decoding="async" class="w-24 h-24 object-contain">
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

        <div class="bg-brand-900/80 border-t border-white/10">
            <div class="section-wrap py-6">
                <p class="text-xs text-white/70 text-center font-medium">Copyright All Rights Reserved © <?php echo e(date('Y')); ?> - Departemen Media Informasi <?php echo e($setting->nama_bem ?? 'BEM Kabinet NawaSena'); ?> | STT NURUL FIKRI</p>
            </div>
        </div>
    </footer>

    <?php echo $__env->yieldPushContent('scripts'); ?>
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const mobileNavToggle = document.getElementById('mobile-nav-toggle');
            const mobileNav = document.getElementById('mobile-nav');

            if (mobileNavToggle && mobileNav) {
                const [menuIcon, closeIcon] = mobileNavToggle.querySelectorAll('i');
                const setMobileNavOpen = (isOpen) => {
                    mobileNav.hidden = !isOpen;
                    mobileNavToggle.setAttribute('aria-expanded', String(isOpen));
                    mobileNavToggle.setAttribute('aria-label', isOpen ? 'Tutup navigasi' : 'Buka navigasi');
                    menuIcon.hidden = isOpen;
                    closeIcon.hidden = !isOpen;
                };

                mobileNavToggle.addEventListener('click', () => {
                    setMobileNavOpen(mobileNav.hidden);
                });
                mobileNav.addEventListener('click', (event) => {
                    if (event.target.closest('a')) setMobileNavOpen(false);
                });
                document.addEventListener('keydown', (event) => {
                    if (event.key === 'Escape') setMobileNavOpen(false);
                });
            }

            const navShell = document.querySelector('.nav-shell');
            const updateNavOnScroll = () => {
                navShell?.classList.toggle('nav-shell--solid', window.scrollY > 24);
            };
            window.addEventListener('scroll', updateNavOnScroll, { passive: true });
            updateNavOnScroll();

            if (window.AOS) {
                AOS.init({
                    duration: 520,
                    easing: 'ease-out-cubic',
                    once: true,
                    offset: 64,
                    disable: window.matchMedia('(prefers-reduced-motion: reduce)').matches,
                });
                document.body.classList.add('aos-ready');
            }

            const navLinks = Array.from(document.querySelectorAll('.nav-link[href*="#"]'));
            const observedSections = navLinks
                .map((link) => {
                    const targetUrl = new URL(link.href, window.location.href);
                    return targetUrl.pathname === window.location.pathname
                        ? document.getElementById(targetUrl.hash.slice(1))
                        : null;
                })
                .filter(Boolean);

            if ('IntersectionObserver' in window && observedSections.length) {
                const observer = new IntersectionObserver((entries) => {
                    const visibleSection = entries
                        .filter((entry) => entry.isIntersecting)
                        .sort((a, b) => a.boundingClientRect.top - b.boundingClientRect.top)[0];

                    if (!visibleSection) return;

                    navLinks.forEach((link) => {
                        const targetUrl = new URL(link.href, window.location.href);
                        const isActive = targetUrl.hash === `#${visibleSection.target.id}`;
                        link.classList.toggle('is-active', isActive);
                        if (isActive) {
                            link.setAttribute('aria-current', 'location');
                        } else {
                            link.removeAttribute('aria-current');
                        }
                    });
                }, { rootMargin: '-20% 0px -65% 0px' });

                observedSections.forEach((section) => observer.observe(section));
            }
        });
    </script>
    
</body>
</html>

<?php /**PATH C:\xampp\htdocs\bem\resources\views/layouts/public-bem.blade.php ENDPATH**/ ?>