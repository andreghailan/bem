

<?php $__env->startSection('title', 'Beranda'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $heroImage = asset('images/bem-hero.png');
?>
<section id="beranda" role="region" aria-labelledby="hero-heading" class="relative overflow-hidden min-h-screen flex items-center pt-28 pb-20">
    <!-- Background Image -->
    <div class="absolute inset-0 z-0 bg-[#0F172A]">
        <img src="<?php echo e($heroImage); ?>" alt="Foto kegiatan BEM" fetchpriority="high" decoding="async" class="w-full h-full object-cover object-center opacity-90">
        
        <!-- Decorative Pattern Overlay (Batik) -->
        <div class="absolute inset-0 opacity-[0.15] z-10" style="background-image: url('<?php echo e(asset('images/pattern-bg.jpg')); ?>'); background-repeat: repeat; background-size: 350px;"></div>

        <!-- Premium Gradient Overlay: Sangat pekat di kiri untuk teks, perlahan memudar di kanan agar foto BEM jelas terlihat -->
        <div class="absolute inset-0 bg-gradient-to-r from-[#0F172A] via-[#0F172A]/90 md:via-[#0F172A]/70 to-transparent z-10"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-[#0F172A] via-transparent to-transparent z-10 opacity-80"></div>
        
        <!-- Cinematic Film Grain / Noise Texture Overlay -->
        <svg class="absolute inset-0 w-full h-full opacity-[0.25] mix-blend-overlay z-10 pointer-events-none">
            <filter id="noiseFilter">
                <feTurbulence type="fractalNoise" baseFrequency="0.85" numOctaves="3" stitchTiles="stitch"/>
            </filter>
            <rect width="100%" height="100%" filter="url(#noiseFilter)"/>
        </svg>
    </div>

    <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-20 flex items-center py-12">
        <!-- Content Container -->
        <div class="w-full lg:w-3/5 text-left">
            
            <!-- Sleek Top Badge -->
            <div class="inline-flex items-center gap-3 px-4 py-2 rounded-lg bg-white/5 backdrop-blur-sm border border-white/10 mb-8" data-aos="fade-right">
                <span class="relative flex h-2 w-2">
                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[#FABA3B] opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-2 w-2 bg-[#FABA3B]"></span>
                </span>
                <span class="text-white/80 text-xs font-bold tracking-widest uppercase">
                    <?php echo e($setting->nama_bem ?? 'BEM Kabinet NawaSena'); ?> <?php echo e($setting->periode ?? ''); ?>

                </span>
            </div>

            <!-- Main Heading (Clean & Premium Typography) -->
            <h1 id="hero-heading" class="text-white font-display text-5xl md:text-7xl font-black tracking-tight leading-[1.1]" data-aos="fade-up" data-aos-delay="100">
                PERBAIKI <br class="hidden sm:block" />
                YANG KERUH, <br />
                <span class="text-[#FABA3B]">RANGKUL</span> <br class="hidden sm:block" />
                <span class="text-[#FABA3B]">YANG RAPUH.</span>
            </h1>

            <!-- Description (Readable & Well-spaced) -->
            <p class="mt-8 text-slate-300 text-lg md:text-xl leading-relaxed font-medium max-w-xl" data-aos="fade-up" data-aos-delay="200">
                Selamat datang di website resmi Badan Eksekutif Mahasiswa. <?php echo e($setting->visi ?? 'Mewujudkan BEM yang responsif, dekat dengan mahasiswa, dan menjadi ruang aspirasi yang mendorong terciptanya lingkungan kampus yang progresif dan aktif.'); ?>

            </p>

            <!-- Action Buttons (Modern & Minimalist) -->
            <div class="mt-10 flex flex-col sm:flex-row items-center gap-4" data-aos="fade-up" data-aos-delay="300">
                <a href="#tentang" class="w-full sm:w-auto px-8 py-3.5 rounded-lg text-sm font-bold bg-[#FABA3B] text-[#0F172A] hover:bg-white transition-colors flex items-center justify-center gap-2">
                    Lebih Kenal Kami
                    <i class="fa-solid fa-arrow-right text-xs"></i>
                </a>
                <a href="#program-kerja" class="w-full sm:w-auto px-8 py-3.5 rounded-lg text-sm font-bold bg-white/5 backdrop-blur-md text-white border border-white/10 hover:bg-white/10 transition-colors flex items-center justify-center">
                    Program Kerja
                </a>
            </div>
            
            <!-- Quick Stats / Highlight (Optional Premium Touch) -->
            <div class="mt-14 pt-8 border-t border-white/10 flex items-center gap-8" data-aos="fade-up" data-aos-delay="400">
                <div>
                    <p class="text-white font-bold text-xl">Mewujudkan</p>
                    <p class="text-slate-400 text-sm">Perubahan Nyata</p>
                </div>
                <div class="w-px h-10 bg-white/10"></div>
                <div>
                    <p class="text-white font-bold text-xl">Kolaborasi</p>
                    <p class="text-slate-400 text-sm">Aksi Mahasiswa</p>
                </div>
            </div>
            
        </div>
    </div>

    <!-- Animated SVG Wave Divider -->
    <div class="absolute bottom-0 left-0 w-full overflow-hidden leading-[0] z-20 pointer-events-none" style="transform: translateY(1px);">
        <svg class="relative block w-full h-[60px] md:h-[100px]" xmlns="http://www.w3.org/2000/svg" viewBox="0 24 150 28" preserveAspectRatio="none" shape-rendering="auto">
            <defs>
                <path id="gentle-wave" d="M-160 44c30 0 58-18 88-18s 58 18 88 18 58-18 88-18 58 18 88 18 v44h-352z" />
            </defs>
            <g class="parallax">
                <use href="#gentle-wave" x="48" y="0" fill="rgba(244, 245, 248, 0.7)" />
                <use href="#gentle-wave" x="48" y="3" fill="rgba(244, 245, 248, 0.5)" />
                <use href="#gentle-wave" x="48" y="5" fill="rgba(244, 245, 248, 0.3)" />
                <use href="#gentle-wave" x="48" y="7" fill="#F4F5F8" />
            </g>
        </svg>
    </div>
    <style>
        .parallax > use {
            animation: move-forever 25s cubic-bezier(.55,.5,.45,.5) infinite;
        }
        .parallax > use:nth-child(1) { animation-delay: -2s; animation-duration: 7s; }
        .parallax > use:nth-child(2) { animation-delay: -3s; animation-duration: 10s; }
        .parallax > use:nth-child(3) { animation-delay: -4s; animation-duration: 13s; }
        .parallax > use:nth-child(4) { animation-delay: -5s; animation-duration: 20s; }
        @keyframes move-forever {
            0% { transform: translate3d(-90px,0,0); }
            100% { transform: translate3d(85px,0,0); }
        }
        .portrait-card {
            transform: perspective(900px) rotateX(0) rotateY(0) rotateZ(0);
            transform-style: preserve-3d;
            transition: transform 450ms cubic-bezier(.2,.8,.2,1);
        }
        .portrait-stack:hover .portrait-card--left,
        .portrait-stack:focus-within .portrait-card--left,
        .portrait-stack.is-spread .portrait-card--left {
            transform: perspective(900px) translateX(-6px) rotateY(-5deg) rotateX(2deg) rotateZ(-1deg) scale(.98);
        }
        .portrait-stack:hover .portrait-card--right,
        .portrait-stack:focus-within .portrait-card--right,
        .portrait-stack.is-spread .portrait-card--right {
            transform: perspective(900px) translateX(6px) rotateY(5deg) rotateX(2deg) rotateZ(1deg) scale(.98);
        }
        .portrait-stack:hover .portrait-control,
        .portrait-stack:focus-within .portrait-control,
        .portrait-stack.is-spread .portrait-control { z-index: 20; }
        #program-kerja .program-static-track {
            flex-wrap: wrap;
            justify-content: center;
            overflow: visible;
            scroll-snap-type: none;
        }
        #program-kerja .program-static-track > article {
            flex: 0 1 calc((100% - 1.25rem) / 2);
            max-width: 24rem;
            scroll-snap-align: none;
        }
        #program-kerja .program-3d-stage {
            display: block;
            min-height: 360px;
            overflow: hidden;
            padding: 10px 0;
            perspective: 1100px;
            scroll-snap-type: none;
        }
        #program-kerja .program-3d-stage > article {
            position: absolute;
            top: 10px;
            left: 50%;
            width: 78%;
            max-width: 24rem;
            flex: none;
            transform-style: preserve-3d;
            transition: transform 450ms cubic-bezier(.2,.8,.2,1), opacity 450ms ease, filter 450ms ease;
            scroll-snap-align: none;
        }
        #program-kerja .program-3d-stage > article.program-3d-active {
            z-index: 3;
            opacity: 1;
            filter: none;
            transform: translateX(-50%) scale(1.02);
            animation: program-card-float 5s ease-in-out infinite;
        }
        #program-kerja .program-3d-stage > article.program-3d-left {
            z-index: 2;
            opacity: .68;
            filter: saturate(.72);
            transform: translateX(calc(-50% - 98%)) rotateY(16deg) scale(.84);
        }
        #program-kerja .program-3d-stage > article.program-3d-right {
            z-index: 2;
            opacity: .68;
            filter: saturate(.72);
            transform: translateX(calc(-50% + 98%)) rotateY(-16deg) scale(.84);
        }
        #program-kerja .program-3d-stage > article.program-3d-hidden {
            z-index: 0;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transform: translateX(-50%) scale(.72);
        }
        #program-kerja .program-3d-stage .program-card-actions {
            pointer-events: none;
        }
        #program-kerja .program-3d-stage > article.program-3d-active .program-card-actions {
            pointer-events: auto;
        }
        @keyframes program-card-float {
            0%, 100% { translate: 0 0; }
            50% { translate: 0 -5px; }
        }
        #anggota .member-department-card {
            transform-style: preserve-3d;
            transition: transform 350ms cubic-bezier(.2,.8,.2,1), box-shadow 350ms ease, border-color 350ms ease;
        }
        #anggota .member-department-card:hover,
        #anggota .member-department-card:focus-visible {
            transform: perspective(900px) rotateX(2deg) rotateY(-2deg) translateY(-4px);
        }
        #anggota .member-dialog-panel {
            transition: opacity 200ms ease, transform 200ms ease;
        }
        @media (prefers-reduced-motion: reduce) {
            .portrait-card,
            #program-kerja .program-3d-stage > article,
            #program-kerja [data-aos],
            #anggota [data-aos],
            #anggota .member-department-card,
            #anggota .member-dialog-panel {
                animation: none !important;
                transition: none !important;
            }
            #anggota .member-department-card,
            #program-kerja [data-aos],
            #anggota [data-aos] { transform: none !important; }
            #program-kerja [data-aos],
            #anggota [data-aos] {
                opacity: 1 !important;
                visibility: visible !important;
            }
            #program-kerja .program-3d-stage > article.program-3d-active { translate: none !important; }
            #anggota .member-department-grid,
            #anggota .member-dialog-overlay,
            #anggota .member-department-card img {
                transition: none !important;
            }
            #anggota .member-department-card img { transform: none !important; }
        }
        @media (max-width: 639px) {
            #program-kerja .program-static-track > article { flex-basis: 100%; }
            #program-kerja .program-3d-stage > article.program-3d-left {
                transform: translateX(calc(-50% - 98%)) scale(.88);
            }
            #program-kerja .program-3d-stage > article.program-3d-right {
                transform: translateX(calc(-50% + 98%)) scale(.88);
            }
        }
        @media (min-width: 640px) {
            #program-kerja .program-static-track > article { flex-basis: calc((100% - 1.25rem) / 2); }
            #program-kerja .program-3d-stage > article { width: 52%; }
        }
        @media (min-width: 1024px) {
            #program-kerja .program-static-track > article { flex-basis: calc((100% - 2.5rem) / 3); }
            #program-kerja .program-3d-stage > article { width: 36%; }
        }
    </style>
</section>

<section id="tentang" class="section-wrap py-12 md:py-16 relative" style="background-color: #ffffff;">
    <div class="absolute inset-0 opacity-[0.12] z-0" style="background-image: url('<?php echo e(asset('images/pattern-bg.jpg')); ?>'); background-repeat: repeat; background-size: 350px;"></div>
    <div class="rounded-[2.5rem] p-8 md:p-12 border border-white/10 shadow-2xl backdrop-blur-xl bg-[#252756]/90 relative overflow-hidden z-10" data-aos="fade-up">
        <div class="absolute top-0 right-0 w-80 h-80 opacity-[0.08] rounded-full blur-3xl" style="background: #FABA3B;"></div>
        
        <p class="section-kicker text-center relative mb-6"><i class="fa-solid fa-people-group mr-2" aria-hidden="true"></i>Kepemimpinan BEM</p>
        <h2 class="font-display text-center text-white text-5xl md:text-7xl font-black leading-tight" data-aos="fade-up">Pimpinan<span class="text-[#ffe08a]"> Organisasi</span></h2>

        <div class="relative grid lg:grid-cols-[1fr_1.15fr_1fr] gap-8 lg:gap-6 items-center mt-12">
            <article class="text-center lg:text-right group relative z-10" data-aos="fade-right">
                <div class="inline-block px-3 py-1 rounded-full bg-[#ff8c3a]/20 text-[#ff8c3a] text-xs font-bold uppercase tracking-widest mb-3">Presiden Mahasiswa</div>
                <h3 class="mt-3 text-3xl md:text-4xl font-black text-white group-hover:text-[#ffe08a] transition" style="text-shadow: 0 4px 12px rgba(0,0,0,0.5), 0 0 20px rgba(255,224,138,0.3);"><?php echo e($setting->nama_presma ?? 'Nama Presma'); ?></h3>
                <p class="text-sm text-white/70 mt-2 font-medium"><?php echo e($setting->prodi_presma ?? '-'); ?></p>
                <p class="text-sm text-white/80 mt-5 leading-relaxed">Mengarahkan gerak strategis organisasi untuk memastikan tiap program kerja menghasilkan dampak nyata dan terukur bagi mahasiswa.</p>
            </article>

            <div class="portrait-stack relative mx-auto grid w-full max-w-[30rem] grid-cols-2 items-end gap-3 z-10" x-data="{ spread: false }" :class="{ 'is-spread': spread }">
                <!-- Glow effect -->
                <div class="absolute -inset-8 rounded-full opacity-25 blur-3xl -z-10" style="background: rgba(250,186,59,0.18);"></div>
                
                <!-- Presma Card -->
                <button type="button" @click="spread = !spread" :aria-pressed="spread" aria-label="Tampilkan foto Presiden Mahasiswa" class="portrait-control relative z-10 w-full max-w-[13rem] justify-self-center p-0 border-0 bg-transparent text-left group/presma cursor-pointer focus-visible:ring-4 focus-visible:ring-gold-500 rounded-[2rem]" data-aos="zoom-in" data-aos-delay="100">
                    <div class="portrait-card portrait-card--left relative aspect-[4/5] rounded-[2rem] overflow-hidden border-4 border-white/40 shadow-2xl shadow-[#ff8c3a]/30 hover:shadow-[0_30px_60px_rgba(255,140,58,0.4)] transition duration-500 group-hover/presma:border-[#ff8c3a]/60">
                        <img src="<?php echo e($setting?->foto_presma ? asset('storage/' . $setting->foto_presma) : 'https://placehold.co/400x520/png'); ?>" alt="Foto Presiden Mahasiswa" loading="lazy" decoding="async" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-[#252756]/70 opacity-0 group-hover/presma:opacity-100 transition duration-500"></div>
                    </div>
                </button>

                <!-- Wapresma Card -->
                <button type="button" @click="spread = !spread" :aria-pressed="spread" aria-label="Tampilkan foto Wakil Presiden Mahasiswa" class="portrait-control relative z-10 w-full max-w-[13rem] justify-self-center p-0 border-0 bg-transparent text-left group/wapresma cursor-pointer focus-visible:ring-4 focus-visible:ring-gold-500 rounded-[2rem]" data-aos="zoom-in" data-aos-delay="200">
                    <div class="portrait-card portrait-card--right relative aspect-[4/5] rounded-[2rem] overflow-hidden border-4 border-white/40 shadow-2xl shadow-[#ffe08a]/30 hover:shadow-[0_30px_60px_rgba(255,224,138,0.4)] transition duration-500 group-hover/wapresma:border-[#ffe08a]/60">
                        <img src="<?php echo e($setting?->foto_wapresma ? asset('storage/' . $setting->foto_wapresma) : 'https://placehold.co/400x520/png'); ?>" alt="Foto Wakil Presiden Mahasiswa" loading="lazy" decoding="async" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-[#252756]/70 opacity-0 group-hover/wapresma:opacity-100 transition duration-500"></div>
                    </div>
                </button>
            </div>

            <article class="text-center lg:text-left group relative z-10" data-aos="fade-left">
                <div class="inline-block px-3 py-1 rounded-full bg-[#ffe08a]/20 text-[#ffe08a] text-xs font-bold uppercase tracking-widest mb-3">Wakil Presiden Mahasiswa</div>
                <h3 class="mt-3 text-3xl md:text-4xl font-black text-white group-hover:text-[#ffe08a] transition" style="text-shadow: 0 4px 12px rgba(0,0,0,0.5), 0 0 20px rgba(255,224,138,0.3);"><?php echo e($setting->nama_wapresma ?? 'Nama Wapresma'); ?></h3>
                <p class="text-sm text-white/70 mt-2 font-medium"><?php echo e($setting->prodi_wapresma ?? '-'); ?></p>
                <p class="text-sm text-white/80 mt-5 leading-relaxed">Memastikan sinkronisasi lintas departemen, menjaga ritme eksekusi kabinet, dan memperkuat koordinasi layanan mahasiswa secara berkelanjutan.</p>
            </article>
        </div>
    </div>

    <div class="grid xl:grid-cols-5 gap-6 mt-6">
        <article class="panel-organic p-6 xl:col-span-2" data-aos="fade-up">
            <img src="<?php echo e($setting?->logo ? asset('storage/' . $setting->logo) : 'https://placehold.co/220x220/png'); ?>" alt="Logo BEM" class="w-24 h-24 object-contain">
            <h3 class="section-title text-[2rem] mt-5">Visi dan Misi</h3>
            <p class="text-[#5e6675] mt-3 leading-relaxed">Arah gerak BEM dalam menghadirkan organisasi mahasiswa yang kolaboratif, solutif, dan berorientasi dampak.</p>
            <a href="#program-kerja" class="inline-flex mt-6 px-4 py-2 rounded-lg bg-[#252756] text-white text-sm font-semibold">Tentang Kami</a>
        </article>

        <article class="panel-soft p-7 xl:col-span-3" data-aos="fade-up" data-aos-delay="80">
            <h4 class="text-xl font-semibold text-[#252756]">Visi</h4>
            <p class="text-[#5e6675] mt-2 leading-relaxed whitespace-pre-line"><?php echo e($setting->visi ?? '-'); ?></p>

            <h4 class="text-xl font-semibold text-[#252756] mt-6">Misi</h4>
            <div class="text-[#5e6675] mt-2 leading-relaxed whitespace-pre-line"><?php echo e($setting->misi ?? '-'); ?></div>
        </div>
        </div>
    </div>
</section>

<section class="section-wrap py-12 md:py-16 relative" style="background-color: #ffffff;">
    <div class="absolute inset-0 opacity-[0.12] z-0" style="background-image: url('<?php echo e(asset('images/pattern-bg.jpg')); ?>'); background-repeat: repeat; background-size: 350px;"></div>
    <div class="rounded-[2.5rem] px-6 md:px-12 py-12 md:py-16 border border-white/10 shadow-2xl backdrop-blur-xl bg-[#252756]/80 relative z-10" data-aos="fade-up">
    <div class="text-center mb-12">
        <p class="inline-block px-4 py-2 rounded-full bg-[#ffe08a]/20 text-[#ffe08a] text-xs font-bold uppercase tracking-widest mb-4"><i class="fa-solid fa-star mr-1"></i> Fondasi Kami</p>
        <h2 class="font-display text-center text-white text-5xl md:text-7xl font-black leading-tight" data-aos="fade-up">Nilai<span class="text-[#ffe08a]"> Utama</span></h2>
    </div>
    
    <div class="grid md:grid-cols-3 gap-6 mt-12 stagger-grid">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $nilaiUtama; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                <article class="group relative" data-aos="fade-up" data-aos-delay="<?php echo e($loop->index * 100); ?>">
                    <div class="relative p-8 rounded-2xl border border-white/20 bg-white/10 backdrop-blur-xl shadow-xl hover:shadow-[0_20px_60px_rgba(250,186,59,0.2)] hover:border-[#FABA3B]/40 transition duration-500 overflow-hidden group">
                        <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition duration-500" style="background: rgba(250,186,59,0.08);"></div>
                        <div class="relative z-10">
                            <div class="w-24 h-24 mx-auto relative grid place-items-center group-hover:scale-110 transition duration-500">
                                <div class="absolute inset-0 bg-[#FABA3B] blur-2xl opacity-20 group-hover:opacity-50 transition duration-500 rounded-full"></div>
                                <?php
                                    $icon = 'fa-solid fa-handshake';
                                    if ($item->icon && \Illuminate\Support\Str::contains($item->icon, 'fa-')) {
                                        $icon = $item->icon;
                                    } else {
                                        $icons = ['fa-solid fa-shield-halved', 'fa-solid fa-users', 'fa-solid fa-lightbulb', 'fa-solid fa-rocket', 'fa-solid fa-gem'];
                                        $icon = $icons[$loop->index % count($icons)];
                                    }
                                ?>
                                <i class="<?php echo e($icon); ?> text-[3.5rem] text-[#FABA3B] drop-shadow-[0_0_15px_rgba(250,186,59,0.3)] group-hover:text-white transition duration-500 relative z-10"></i>
                            </div>
                            <h3 class="mt-6 text-xl md:text-2xl font-black text-white group-hover:text-[#ffe08a] transition"><?php echo e($item->judul); ?></h3>
                            <p class="mt-3 text-sm md:text-base leading-relaxed text-white/90 max-w-md mx-auto">
                                <?php echo e($item->deskripsi); ?>

                            </p>
                        </div>
                    </div>
                </article>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <div class="md:col-span-3 text-center text-white/60">Belum ada data nilai utama.</div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
    </div>
</section>

<section id="program-kerja" class="section-wrap py-10 md:py-14" style="background: rgba(37,39,86,0.08);" x-data="{
    filter: 'Semua',
    active: null,
    activeIndex: 0,
    isCarousel: false,
    touchStartX: 0,
    init() { this.$nextTick(() => this.updateCarousel()); },
    visibleCards() {
        const track = this.$refs.track;
        if (!track) return [];
        return [...track.querySelectorAll('[data-program-card]')]
            .filter((card) => getComputedStyle(card).display !== 'none');
    },
    setFilter(value) {
        this.filter = value;
        this.activeIndex = 0;
        this.$nextTick(() => {
            this.updateCarousel();
        });
    },
    updateCarousel() {
        const cards = this.visibleCards();
        this.isCarousel = cards.length > 2;
        if (!this.isCarousel || this.activeIndex >= cards.length) this.activeIndex = 0;
    },
    cardPosition(card) {
        const cards = this.visibleCards();
        const index = cards.indexOf(card);
        if (index < 0) return 'program-card-hidden';
        if (cards.length <= 2) return 'program-card-static';
        let offset = (index - this.activeIndex + cards.length) % cards.length;
        if (offset > cards.length / 2) offset -= cards.length;
        if (Math.abs(offset) > 1) return 'program-3d-hidden';
        if (offset === 0) return 'program-3d-active';
        return offset < 0 ? 'program-3d-left' : 'program-3d-right';
    },
    isActionEnabled(card) {
        return !this.isCarousel || this.visibleCards().indexOf(card) === this.activeIndex;
    },
    selectCard(card) {
        if (!this.isCarousel) return;
        const index = this.visibleCards().indexOf(card);
        if (index >= 0) this.activeIndex = index;
    },
    moveCarousel(direction) {
        const count = this.visibleCards().length;
        if (count < 3) return;
        this.activeIndex = (this.activeIndex + direction + count) % count;
    },
    startSwipe(event) {
        this.touchStartX = event.changedTouches[0].screenX;
    },
    endSwipe(event) {
        const distance = event.changedTouches[0].screenX - this.touchStartX;
        if (Math.abs(distance) < 45) return;
        this.moveCarousel(distance < 0 ? 1 : -1);
    },
}">
    <div class="rounded-[2.5rem] border border-white/10 shadow-2xl backdrop-blur-xl bg-[#252756]/85 px-5 sm:px-6 md:px-10 py-9 md:py-12">
        <div class="text-center" data-aos="fade-up">
            <p class="inline-block px-4 py-2 rounded-full bg-[#ff8c3a]/20 text-[#ff8c3a] text-xs font-bold uppercase tracking-widest mb-3"><i class="fa-solid fa-bolt mr-1"></i> Gerak Strategis</p>
            <h2 class="font-display text-4xl md:text-5xl text-white font-black leading-tight">Program Kerja<br><span class="text-[#ffe08a]">Unggulan</span></h2>
            <p class="mt-4 text-white/80 text-sm md:text-base max-w-3xl mx-auto leading-relaxed">Rangkaian Program Kerja Unggulan yang Mendorong Inovasi, Kolaborasi, dan Dampak Nyata Bagi Mahasiswa</p>
        </div>

        <div class="flex flex-wrap justify-center gap-2.5 mt-7" data-aos="fade-up" data-aos-delay="100">
            <button type="button" @click="setFilter('Semua')" :aria-pressed="filter === 'Semua'" :class="filter === 'Semua' ? 'bg-[#FABA3B] text-[#252756] border-[#FABA3B] shadow-lg shadow-[#E55836]/40 scale-105' : 'bg-white/15 text-white/90 border-white/30 hover:bg-white/20 hover:border-white/50'" class="px-5 py-2.5 rounded-full border text-xs font-semibold transition duration-300">Semua</button>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $departemenProker; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dep): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                <button type="button" @click="setFilter(<?php echo \Illuminate\Support\Js::from($dep)->toHtml() ?>)" :aria-pressed="filter === <?php echo \Illuminate\Support\Js::from($dep)->toHtml() ?>" :class="filter === <?php echo \Illuminate\Support\Js::from($dep)->toHtml() ?> ? 'bg-[#FABA3B] text-[#252756] border-[#FABA3B] shadow-lg shadow-[#E55836]/40 scale-105' : 'bg-white/15 text-white/90 border-white/30 hover:bg-white/20 hover:border-white/50'" class="px-5 py-2.5 rounded-full border text-xs font-semibold transition duration-300"><?php echo e($dep); ?></button>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>

        <div class="mt-7" data-aos="fade-up" @resize.window.debounce.100ms="updateCarousel()">
            <div class="program-carousel-track" x-ref="track" :class="isCarousel ? 'program-3d-stage' : 'program-static-track'" @touchstart.passive="startSwipe($event)" @touchend="endSwipe($event)">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $programKerja; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $proker): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                <article data-program-card x-show="filter === 'Semua' || filter === <?php echo \Illuminate\Support\Js::from($proker->departemen)->toHtml() ?>" :class="cardPosition($el)" @click="selectCard($el)" class="group w-full">
                    <div class="relative rounded-3xl overflow-hidden border-2 border-white/20 shadow-2xl shadow-[#E55836]/20 group-hover:shadow-[0_24px_60px_rgba(229,88,54,0.3)] group-hover:border-[#FABA3B]/50 h-[340px] bg-[#252756] transition duration-500">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($proker->gambar): ?>
                            <img src="<?php echo e(asset('storage/' . $proker->gambar)); ?>" alt="<?php echo e($proker->judul); ?>" loading="lazy" decoding="async" class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition duration-700 brightness-75 group-hover:brightness-90">
                        <?php else: ?>
                            <div class="absolute inset-0 bg-gradient-to-br from-[#252756] via-[#34386f] to-[#E55836]/80" aria-hidden="true"></div>
                            <div class="absolute right-5 top-5 grid h-12 w-12 place-items-center rounded-2xl border border-white/20 bg-white/10 text-[#ffe08a]" aria-hidden="true"><i class="fa-solid fa-bolt"></i></div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <div class="absolute inset-0 bg-[#252756]/55 group-hover:bg-[#252756]/70 transition duration-500"></div>

                        <!-- Content Overlay -->
                        <div class="absolute left-0 right-0 bottom-0 p-4 sm:p-5 z-20 bg-gradient-to-t from-[#252756]/95 via-[#252756]/78 to-transparent">
                            <!-- Badge -->
                            <div class="inline-flex max-w-full items-center gap-2 px-3 py-1.5 rounded-full bg-[#E55836] text-white text-[10px] font-semibold tracking-normal mb-2 shadow-lg shadow-[#E55836]/45 ring-1 ring-white/20 backdrop-blur-sm">
                                <span class="w-2 h-2 rounded-full bg-white"></span>
                                <span class="truncate text-white font-semibold tracking-normal" style="text-shadow: 0 1px 3px rgba(0,0,0,0.65);"><?php echo e($proker->departemen ?? '-'); ?></span>
                            </div>
                            
                            <h3 class="line-clamp-2 min-h-[3.5rem] text-white text-lg md:text-xl font-black leading-tight group-hover:text-[#ffe08a] transition"><?php echo e($proker->judul); ?></h3>
                            <p class="text-white text-xs mt-1.5 line-clamp-2 leading-relaxed font-semibold drop-shadow-[0_2px_4px_rgba(0,0,0,0.8)]"><?php echo e(Illuminate\Support\Str::limit(strip_tags($proker->deskripsi_singkat ?: $proker->konten), 90)); ?></p>
                            
                            <div class="program-card-actions flex items-center justify-between gap-3 mt-3 pt-3 border-t border-white/10">
                                <button type="button" :disabled="!isActionEnabled($el)" :aria-disabled="!isActionEnabled($el)" @click="if (isActionEnabled($el)) active = { judul: <?php echo \Illuminate\Support\Js::from($proker->judul)->toHtml() ?>, konten: <?php echo \Illuminate\Support\Js::from($proker->konten)->toHtml() ?>, status: <?php echo \Illuminate\Support\Js::from($proker->status)->toHtml() ?> }" class="min-h-10 flex-1 px-3 py-2 rounded-lg bg-[#FABA3B] hover:shadow-lg hover:shadow-[#E55836]/50 text-[#252756] text-xs font-bold transition duration-300 disabled:cursor-not-allowed disabled:opacity-70">Ringkasan</button>
                                <a href="<?php echo e(route('proker.show', $proker->slug)); ?>" :tabindex="isActionEnabled($el) ? 0 : -1" :aria-disabled="!isActionEnabled($el)" @click="if (!isActionEnabled($el)) $event.preventDefault()" class="min-h-10 inline-flex items-center px-4 py-2 rounded-lg bg-white/20 hover:bg-white/30 text-white text-xs font-bold transition duration-300">Detail</a>
                            </div>
                        </div>
                    </div>
                </article>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <div class="w-full text-center text-white/60 py-10">Belum ada data program kerja.</div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <div class="mt-4 flex min-h-10 items-center justify-center gap-3" x-show="isCarousel" x-cloak>
                <button type="button" @click="moveCarousel(-1)" aria-label="Program sebelumnya" class="grid h-11 w-11 place-items-center rounded-full border border-white/25 bg-white/10 text-white transition hover:bg-white/20">
                    <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                </button>
                <span class="min-w-12 text-center text-sm font-bold text-white" x-text="(activeIndex + 1) + ' / ' + visibleCards().length"></span>
                <button type="button" @click="moveCarousel(1)" aria-label="Program berikutnya" class="grid h-11 w-11 place-items-center rounded-full border border-white/25 bg-white/10 text-white transition hover:bg-white/20">
                    <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </button>
            </div>

            <div class="mt-7 text-center">
                <a href="<?php echo e(route('proker.index')); ?>" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl border border-[#FABA3B]/60 bg-[#FABA3B] px-6 py-3 text-sm font-bold text-[#252756] shadow-lg shadow-[#E55836]/25 transition hover:-translate-y-0.5 hover:bg-[#ffe08a]">
                    Lihat Semua Program <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </div>

    <div x-show="active" x-cloak role="dialog" aria-modal="true" aria-labelledby="program-modal-title" class="fixed inset-0 z-[70] bg-[#18212e]/72 p-4 md:p-10 backdrop-blur-sm flex items-center justify-center" @click.self="active = null" @keydown.escape.window="active = null">
        <div class="panel p-6 md:p-8 max-w-3xl w-full max-h-[85vh] overflow-y-auto rounded-2xl">
            <div class="flex items-start justify-between gap-4 pb-4 border-b border-[#d9e0e8]">
                <div>
                    <h3 id="program-modal-title" class="font-display text-3xl text-[#1f2b3c]" x-text="active?.judul"></h3>
                    <p class="text-sm text-[#5e6675] mt-1">Status: <span class="font-semibold text-[#2f3e54]" x-text="active?.status"></span></p>
                </div>
                <button @click="active = null" class="px-4 py-2 rounded-lg border border-[#d9e0e8] text-[#1f2b3c] hover:bg-[#f5f7fb] font-semibold">Tutup</button>
            </div>
            <div class="prose prose-sm max-w-none mt-5" x-html="active?.konten"></div>
        </div>
    </div>
</section>

<section id="layanan" class="section-wrap py-12 md:py-16 relative" style="background-color: #f8fafc;">
    <div class="rounded-[2.5rem] border border-black/5 shadow-2xl bg-white p-8 md:p-12 relative overflow-hidden z-10">
        <div class="absolute inset-0 opacity-[0.12] z-0" style="background-image: url('<?php echo e(asset('images/pattern-bg.jpg')); ?>'); background-repeat: repeat; background-size: 350px;"></div>
        <div class="absolute top-0 left-0 w-80 h-80 opacity-[0.06] rounded-full blur-3xl z-0" style="background: #ff8c3a;"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 opacity-[0.05] rounded-full blur-3xl z-0" style="background: #ffe08a;"></div>

        <div class="relative grid lg:grid-cols-12 gap-10 items-start z-10">
            <div class="lg:col-span-4" data-aos="fade-right">
                <p class="section-kicker text-[#ffe08a] mb-3"><i class="fa-solid fa-star mr-1"></i> Layanan BEM</p>
                <h2 class="font-display text-[#252756] text-4xl md:text-5xl font-black leading-tight">Temukan Semua<span class="text-[#E55836]"> Layanan</span> Kami</h2>
                <p class="text-[#252756]/80 mt-6 text-sm md:text-base leading-relaxed">
                    Beragam fitur yang siap mendukung kamu sebagai mahasiswa aktif STT NURUL FIKRI dan memudahkan terhubung dengan BEM serta kegiatan kampus.
                </p>
                <a href="#kontak" class="inline-flex mt-8 px-6 py-3 rounded-xl bg-[#FABA3B] text-[#252756] text-sm font-bold shadow-lg shadow-[#E55836]/40 hover:shadow-[0_20px_40px_rgba(229,88,54,0.4)] transition hover:scale-105">Selengkapnya →</a>
            </div>

            <div class="lg:col-span-8 grid sm:grid-cols-2 xl:grid-cols-3 gap-5 md:gap-6">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $layanan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <?php
                        $lift = $loop->index % 3 === 1 ? 'md:-translate-y-4' : ($loop->index % 3 === 2 ? 'md:translate-y-4' : '');
                    ?>
                    <a href="<?php echo e($item->link_form ?: '#'); ?>" <?php echo $item->link_form ? 'target="_blank" rel="noopener"' : ''; ?>

                       class="group relative rounded-2xl p-6 border border-black/10 bg-white/80 backdrop-blur-sm shadow-xl hover:shadow-[0_20px_50px_rgba(229,88,54,0.15)] hover:border-[#E55836]/30 transition duration-500 overflow-hidden <?php echo e($lift); ?>"
                       data-aos="fade-up" data-aos-delay="<?php echo e($loop->index * 50); ?>">
                        <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition duration-500" style="background: rgba(250,186,59,0.08);"></div>
                        <div class="relative z-10">
                            <?php
                                $icon = 'fa-solid fa-thumbtack';
                                if ($item->icon && \Illuminate\Support\Str::contains($item->icon, 'fa-')) {
                                    $icon = $item->icon;
                                } else {
                                    $icons = ['fa-solid fa-bullhorn', 'fa-solid fa-scale-balanced', 'fa-solid fa-handshake-angle', 'fa-solid fa-comments', 'fa-solid fa-file-signature', 'fa-solid fa-bullseye'];
                                    $icon = $icons[$loop->index % count($icons)];
                                }
                            ?>
                            <div class="w-14 h-14 rounded-2xl border grid place-items-center text-2xl transition duration-500 group-hover:scale-110 shadow-sm <?php echo e($loop->odd ? 'bg-[#FABA3B]/10 border-[#FABA3B]/30 text-[#E55836] group-hover:bg-[#FABA3B] group-hover:text-[#252756] group-hover:border-[#FABA3B] group-hover:shadow-[0_10px_20px_rgba(229,88,54,0.3)]' : 'bg-[#252756]/5 border-[#252756]/15 text-[#252756] group-hover:bg-[#252756] group-hover:text-white group-hover:border-[#252756] group-hover:shadow-[0_10px_20px_rgba(37,39,86,0.3)]'); ?>">
                                <i class="<?php echo e($icon); ?>"></i>
                            </div>
                            <h3 class="font-black text-lg mt-5 text-[#252756] group-hover:text-[#E55836] transition"><?php echo e($item->nama_layanan); ?></h3>
                            <p class="text-xs md:text-sm text-[#252756]/75 mt-3 leading-relaxed"><?php echo e(\Illuminate\Support\Str::limit($item->deskripsi, 90)); ?></p>
                            <div class="mt-4 inline-flex items-center gap-2 text-[#E55836] text-xs font-bold group-hover:gap-3 transition">Lihat layanan <i class="fa-solid fa-arrow-right text-[10px]" aria-hidden="true"></i></div>
                        </div>
                    </a>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <div class="sm:col-span-2 xl:col-span-3 panel p-6 text-[#252756]/70">Belum ada data layanan.</div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </div>
</section>

<section id="galeri" class="section-wrap py-12 md:py-16 relative" style="background: rgba(37,39,86,0.08);" x-data="{
    useThreeD: <?php echo \Illuminate\Support\Js::from($galeri->count() >= 8)->toHtml() ?>,
    isVisible: false,
    isDragging: false,
    reducedMotion: false,
    activePhoto: null,
    photoOpener: null,
    previousDocumentOverflow: null,
    rotationX: 0,
    rotationY: 0,
    targetRotationX: 0,
    targetRotationY: 0,
    dragStartX: 0,
    dragOriginRotationY: 0,
    dragMoved: false,
    dragPointerId: null,
    suppressClickTarget: null,
    suppressClickUntil: 0,
    animationFrame: null,
    observer: null,
    motionQuery: null,
    motionChange: null,
    init() {
        this.$watch('activePhoto', (photo) => {
            this.setScrollLock(Boolean(photo));
            if (photo) this.$nextTick(() => this.$refs.photoDialog?.focus());
        });
        this.motionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
        this.reducedMotion = this.motionQuery.matches;
        this.motionChange = () => {
            this.reducedMotion = this.motionQuery.matches;
            if (this.reducedMotion) {
                this.targetRotationX = this.rotationX;
                this.targetRotationY = this.rotationY;
                this.stopAnimation();
            } else if (this.isVisible && !this.activePhoto) {
                this.startAnimation();
            }
        };
        this.motionQuery.addEventListener('change', this.motionChange);
        if (!this.useThreeD || !('IntersectionObserver' in window)) return;
        this.observer = new IntersectionObserver((entries) => {
            const entry = entries[0];
            this.isVisible = entry.isIntersecting;
            if (this.isVisible && !this.reducedMotion && !this.activePhoto) {
                this.startAnimation();
            } else if (!this.isVisible) {
                this.targetRotationX = 0;
                this.targetRotationY = 0;
                this.stopAnimation();
            }
        }, { threshold: 0.12 });
        this.observer.observe(this.$el);
    },
    destroy() {
        this.stopAnimation();
        this.observer?.disconnect();
        this.motionQuery?.removeEventListener('change', this.motionChange);
        if (this.previousDocumentOverflow !== null) {
            document.documentElement.style.overflow = this.previousDocumentOverflow;
        }
    },
    setScrollLock(locked) {
        const root = document.documentElement;
        if (locked) {
            if (this.previousDocumentOverflow === null) this.previousDocumentOverflow = root.style.overflow;
            root.style.overflow = 'hidden';
        } else if (this.previousDocumentOverflow !== null) {
            root.style.overflow = this.previousDocumentOverflow;
            this.previousDocumentOverflow = null;
        }
        if (locked) this.stopAnimation();
    },
    startAnimation() {
        if (this.animationFrame !== null || !this.isVisible || this.reducedMotion || this.activePhoto || !this.useThreeD) return;
        const animate = () => {
            this.animationFrame = null;
            if (!this.isVisible || this.reducedMotion || this.activePhoto || !this.useThreeD) return;
            this.rotationX += (this.targetRotationX - this.rotationX) * 0.12;
            this.rotationY += (this.targetRotationY - this.rotationY) * 0.12;
            this.$refs.scene.style.transform = `rotateX(${this.rotationX}deg) rotateY(${this.rotationY}deg)`;
            if (Math.abs(this.targetRotationX - this.rotationX) > 0.02 || Math.abs(this.targetRotationY - this.rotationY) > 0.02) {
                this.animationFrame = requestAnimationFrame(animate);
            }
        };
        this.animationFrame = requestAnimationFrame(animate);
    },
    stopAnimation() {
        if (this.animationFrame !== null) cancelAnimationFrame(this.animationFrame);
        this.animationFrame = null;
    },
    movePointer(event) {
        if (this.isDragging) {
            if (event.pointerId !== this.dragPointerId) return;
            const deltaX = event.clientX - this.dragStartX;
            if (Math.abs(deltaX) > 8) this.dragMoved = true;
            if (this.dragMoved && !this.reducedMotion) {
                this.targetRotationY = this.dragOriginRotationY + deltaX * 0.24;
                this.startAnimation();
            }
            return;
        }
        if (this.reducedMotion || event.pointerType === 'touch' || !this.$refs.stage?.contains(event.target)) return;
        const bounds = this.$refs.stage.getBoundingClientRect();
        this.targetRotationY = ((event.clientX - bounds.left) / bounds.width - 0.5) * 14;
        this.targetRotationX = ((event.clientY - bounds.top) / bounds.height - 0.5) * -6;
        this.startAnimation();
    },
    startDrag(event) {
        if (this.reducedMotion || (event.pointerType === 'mouse' && event.button !== 0)) return;
        this.isDragging = true;
        this.dragPointerId = event.pointerId;
        this.dragStartX = event.clientX;
        this.dragOriginRotationY = this.rotationY;
        this.dragMoved = false;
        this.suppressClickTarget = null;
    },
    endDrag(event) {
        if (!this.isDragging || (event.pointerId !== undefined && event.pointerId !== this.dragPointerId)) return;
        if (this.dragMoved && event.type === 'pointerup') {
            this.suppressClickTarget = event.target?.closest?.('[data-gallery-photo]') || null;
            this.suppressClickUntil = performance.now() + 500;
        }
        this.isDragging = false;
        this.dragPointerId = null;
    },
    resetPointer() {
        if (this.isDragging || this.reducedMotion) return;
        this.targetRotationX = 0;
        this.targetRotationY = 0;
        this.startAnimation();
    },
    preventDragClick(event) {
        const photo = event.target.closest?.('[data-gallery-photo]');
        if (photo && photo === this.suppressClickTarget && performance.now() < this.suppressClickUntil) {
            event.preventDefault();
            event.stopPropagation();
            this.suppressClickTarget = null;
            this.suppressClickUntil = 0;
        }
    },
    openPhoto(photo, opener) {
        this.photoOpener = opener;
        this.activePhoto = photo;
    },
    closePhoto() {
        this.activePhoto = null;
        this.$nextTick(() => {
            this.photoOpener?.focus();
            this.photoOpener = null;
        });
    },
}" @click.capture="preventDragClick($event)" @pointermove.window="movePointer($event)" @pointerup.window="endDrag($event)" @pointercancel.window="endDrag($event)">
    <?php
        $galleryCount = $galeri->count();
        $mobileGalleryCount = min(8, $galleryCount);
        $mobileGalleryIndexes = [];
        if ($galleryCount >= 8) {
            for ($index = 0; $index < $mobileGalleryCount; $index++) {
                $mobileGalleryIndexes[] = (int) round($index * $galleryCount / $mobileGalleryCount);
            }
        }
        $galleryRadius = $galleryCount >= 8
            ? (int) ceil((280 / (2 * sin(pi() / $galleryCount)) + 20) * 1.35)
            : 0;
        $mobileGalleryRadius = $galleryCount >= 8
            ? (int) ceil((210 / (2 * sin(pi() / $mobileGalleryCount)) + 20) * 1.35)
            : 0;
    ?>
    <style>
        #galeri .gallery-panel {
            background: radial-gradient(ellipse at center, rgba(52,56,111,.92), #252756 72%);
        }
        #galeri .gallery-grid-background {
            position: absolute;
            inset: -35%;
            border-radius: 50%;
            opacity: .48;
            background-image:
                linear-gradient(rgba(250,186,59,.16) 1px, transparent 1px),
                linear-gradient(90deg, rgba(250,186,59,.16) 1px, transparent 1px);
            background-size: 56px 56px;
            transform: perspective(900px) rotateX(66deg) scale(1.35);
            transform-origin: center 62%;
            -webkit-mask-image: radial-gradient(ellipse at center, #000 12%, transparent 73%);
            mask-image: radial-gradient(ellipse at center, #000 12%, transparent 73%);
            pointer-events: none;
        }
        #galeri .gallery-scene {
            position: relative;
            height: 85vh;
            min-height: 560px;
            max-height: 900px;
            overflow: hidden;
            perspective: var(--gallery-perspective);
            perspective-origin: center 48%;
            transform-style: preserve-3d;
            touch-action: pan-y;
            cursor: grab;
        }
        #galeri .gallery-scene.gallery-is-dragging {
            cursor: grabbing;
            user-select: none;
        }
        #galeri .gallery-is-dragging .gallery-cylinder-card { cursor: grabbing; }
        #galeri .gallery-cylinder {
            position: absolute;
            inset: 0;
            transform-style: preserve-3d;
            will-change: transform;
        }
        #galeri .gallery-cylinder-card {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 15rem;
            height: 10rem;
            margin: -5rem 0 0 -7.5rem;
            overflow: hidden;
            transform: rotateY(var(--gallery-angle)) translateZ(var(--gallery-radius));
            transform-style: preserve-3d;
            backface-visibility: hidden;
        }
        #galeri .gallery-centerpiece {
            position: absolute;
            z-index: 4;
            top: 50%;
            left: 50%;
            width: min(84%, 20rem);
            transform: translate(-50%, -50%) translateZ(calc(var(--gallery-radius) + 32px));
            pointer-events: none;
            text-shadow: 0 2px 18px rgba(15,23,42,.75);
        }
        #galeri .gallery-logo-floating {
            animation: none;
        }
        #galeri .gallery-motion-enabled .gallery-logo-floating {
            animation: gallery-logo-float 5s ease-in-out infinite;
        }
        @keyframes gallery-logo-float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }
        #galeri .gallery-modal-panel {
            max-height: 85vh;
            overflow-y: auto;
        }
        @media (max-width: 639px) {
            #galeri .gallery-scene {
                height: 85svh;
                min-height: 520px;
                max-height: 740px;
                perspective: var(--gallery-mobile-perspective);
            }
            #galeri .gallery-cylinder-card {
                width: 10rem;
                height: 7rem;
                margin: -3.5rem 0 0 -5rem;
                transform: rotateY(var(--gallery-mobile-angle)) translateZ(var(--gallery-mobile-radius)) rotateY(var(--gallery-mobile-correction));
            }
            #galeri .gallery-mobile-hidden { display: none; }
            #galeri .gallery-centerpiece {
                width: min(80%, 17rem);
                transform: translate(-50%, -50%) translateZ(calc(var(--gallery-mobile-radius) + 28px));
            }
        }
        @media (prefers-reduced-motion: reduce) {
            #galeri .gallery-logo-floating { animation: none !important; }
            #galeri .gallery-cylinder-card,
            #galeri .gallery-modal-panel { transition: none !important; }
        }
    </style>

    <div class="gallery-panel relative overflow-hidden rounded-[2.5rem] border border-white/10 shadow-2xl bg-[#252756]/90" :class="{ 'gallery-motion-enabled': isVisible && !reducedMotion && !activePhoto }">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($galleryCount < 8): ?>
            <div class="gallery-grid-background" aria-hidden="true"></div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($galleryCount < 8): ?>
            <div class="relative z-10 px-5 py-10 sm:px-8 md:px-10 md:py-14">
                <div class="text-center">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($setting?->logo): ?>
                        <img src="<?php echo e(asset('storage/' . $setting->logo)); ?>" alt="Logo BEM" loading="lazy" decoding="async" class="mx-auto mb-4 h-16 w-16 object-contain">
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <p class="mb-3 inline-block rounded-full bg-[#ffe08a]/20 px-4 py-2 text-xs font-bold uppercase tracking-widest text-[#ffe08a]"><i class="fa-solid fa-camera mr-1" aria-hidden="true"></i> Momen Berharga</p>
                    <h2 class="font-display text-4xl font-bold leading-tight text-white md:text-6xl">Potret Aktivitas <span class="text-[#ffe08a]">Terkini</span></h2>
                    <p class="mx-auto mt-4 max-w-3xl text-sm leading-relaxed text-white/80 md:text-base">Kumpulan dokumentasi kegiatan terbaru BEM Kabinet NawaSena yang penuh inspirasi dan inovasi.</p>
                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($galeri->isNotEmpty()): ?>
                    <div class="mt-8 grid grid-cols-2 gap-3 sm:grid-cols-3 md:gap-5 lg:grid-cols-4">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $galeri; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $foto): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                            <button type="button" data-gallery-photo aria-label="Lihat foto <?php echo e($foto->judul_kegiatan); ?>" @click="openPhoto({ src: <?php echo \Illuminate\Support\Js::from(asset('storage/' . $foto->foto))->toHtml() ?>, judul: <?php echo \Illuminate\Support\Js::from($foto->judul_kegiatan)->toHtml() ?>, tanggal: <?php echo \Illuminate\Support\Js::from(optional($foto->tanggal_kegiatan)->translatedFormat('d F Y') ?? '-')->toHtml() ?> }, $event.currentTarget)" class="group relative aspect-[4/3] overflow-hidden rounded-2xl border border-white/20 bg-[#34386f] shadow-lg transition hover:border-[#ffe08a]/70 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#ffe08a]">
                                <img src="<?php echo e(asset('storage/' . $foto->foto)); ?>" alt="<?php echo e($foto->judul_kegiatan); ?>" loading="lazy" decoding="async" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                                <span class="absolute inset-x-0 bottom-0 line-clamp-2 bg-gradient-to-t from-[#252756]/90 to-transparent p-3 text-left text-xs font-semibold text-white"><?php echo e($foto->judul_kegiatan); ?></span>
                            </button>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                <?php else: ?>
                    <p class="mt-8 text-center text-sm text-white/75">Belum ada dokumentasi kegiatan.</p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        <?php else: ?>
            <div class="gallery-scene" x-ref="stage" :class="{ 'gallery-is-dragging': isDragging }" style="--gallery-radius: <?php echo e($galleryRadius); ?>px; --gallery-mobile-radius: <?php echo e($mobileGalleryRadius); ?>px; --gallery-perspective: <?php echo e($galleryRadius * 4); ?>px; --gallery-mobile-perspective: <?php echo e($mobileGalleryRadius * 4); ?>px;" @pointerdown="startDrag($event)" @pointerleave="resetPointer()">
                <div class="gallery-grid-background" aria-hidden="true"></div>
                <div x-ref="scene" class="gallery-cylinder">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $galeri; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $foto): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <?php
                            $desktopAngle = (($loop->index + 0.5) * 360 / $galleryCount);
                            if ($desktopAngle > 180) $desktopAngle -= 360;
                            $mobileIndex = array_search($loop->index, $mobileGalleryIndexes, true);
                            $mobileAngle = $mobileIndex === false ? 0 : (($mobileIndex + 0.5) * 360 / $mobileGalleryCount);
                            if ($mobileAngle > 180) $mobileAngle -= 360;
                            $mobileCorrection = $mobileIndex === false
                                ? 0
                                : -$mobileAngle + max(-18, min(18, $mobileAngle));
                        ?>
                        <button type="button" data-gallery-photo aria-label="Lihat foto <?php echo e($foto->judul_kegiatan); ?>" @click="openPhoto({ src: <?php echo \Illuminate\Support\Js::from(asset('storage/' . $foto->foto))->toHtml() ?>, judul: <?php echo \Illuminate\Support\Js::from($foto->judul_kegiatan)->toHtml() ?>, tanggal: <?php echo \Illuminate\Support\Js::from(optional($foto->tanggal_kegiatan)->translatedFormat('d F Y') ?? '-')->toHtml() ?> }, $event.currentTarget)" class="gallery-cylinder-card gallery-photo group cursor-grab rounded-2xl border-2 border-white/25 bg-[#34386f] shadow-2xl shadow-[#0f172a]/50 transition duration-300 hover:border-[#ffe08a] focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#ffe08a] <?php echo e($mobileIndex === false ? 'gallery-mobile-hidden' : ''); ?>" style="--gallery-angle: <?php echo e($desktopAngle); ?>deg; --gallery-radius: <?php echo e($galleryRadius); ?>px; --gallery-mobile-angle: <?php echo e($mobileAngle); ?>deg; --gallery-mobile-radius: <?php echo e($mobileGalleryRadius); ?>px; --gallery-mobile-correction: <?php echo e($mobileCorrection); ?>deg;">
                            <img src="<?php echo e(asset('storage/' . $foto->foto)); ?>" alt="<?php echo e($foto->judul_kegiatan); ?>" loading="lazy" decoding="async" class="h-full w-full object-cover">
                        </button>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>

                <div class="gallery-centerpiece text-center">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($setting?->logo): ?>
                        <img src="<?php echo e(asset('storage/' . $setting->logo)); ?>" alt="Logo BEM" loading="lazy" decoding="async" class="gallery-logo-floating mx-auto mb-4 h-16 w-16 object-contain drop-shadow-lg md:h-20 md:w-20">
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <h2 class="font-display text-3xl font-bold leading-tight text-white md:text-5xl">Potret Aktivitas <span class="text-[#ffe08a]">Terkini</span></h2>
                    <p class="mt-3 text-xs leading-relaxed text-white/85 md:text-sm">Kumpulan dokumentasi kegiatan terbaru BEM Kabinet NawaSena.</p>
                </div>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    <div x-show="activePhoto" x-cloak x-transition.opacity class="fixed inset-0 z-[90] flex items-center justify-center bg-[#18212e]/85 p-4 backdrop-blur-sm" @click.self="closePhoto()" @keydown.escape.window="if (activePhoto) closePhoto()">
        <div x-ref="photoDialog" tabindex="-1" role="dialog" aria-modal="true" aria-labelledby="gallery-modal-title" class="gallery-modal-panel w-full max-w-4xl rounded-3xl border border-white/15 bg-[#252756] p-4 shadow-2xl md:p-6">
            <div class="mb-4 flex items-start justify-between gap-4">
                <div>
                    <h3 id="gallery-modal-title" class="font-display text-xl font-semibold text-white md:text-2xl" x-text="activePhoto?.judul"></h3>
                    <p class="mt-1 text-sm text-white/70" x-text="activePhoto?.tanggal"></p>
                </div>
                <button type="button" @click="closePhoto()" aria-label="Tutup foto" class="grid h-11 w-11 shrink-0 place-items-center rounded-full border border-white/20 text-white transition hover:bg-white/10 focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#ffe08a]">
                    <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                </button>
            </div>
            <img :src="activePhoto?.src" :alt="activePhoto?.judul" class="mx-auto max-h-[68vh] w-full rounded-2xl object-contain">
        </div>
    </div>
</section>

<section class="section-wrap py-8 md:py-12">
    <div class="panel grid lg:grid-cols-2 gap-8 items-center p-6 md:p-8 bg-[#f5f7fb]">
        <div data-aos="fade-up">
            <p class="text-sm uppercase tracking-wide text-[#5e6675]">Video</p>
            <h2 class="section-title mt-2">Profil Organisasi</h2>
            <p class="text-[#5e6675] mt-3">Kenali lebih dekat gerakan, program, dan semangat kolaborasi BEM.</p>
        </div>
        <div data-aos="fade-left" class="aspect-video rounded-2xl overflow-hidden bg-[#eef1f4] border border-[#d9e0e8]">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($setting?->link_youtube_profile): ?>
                <?php
                    $embedUrl = preg_replace('/watch\?v=([^&]+)/', 'embed/$1', $setting->link_youtube_profile);
                ?>
                <iframe class="w-full h-full" src="<?php echo e($embedUrl); ?>" title="Profil Organisasi" loading="lazy" allowfullscreen></iframe>
            <?php else: ?>
                <div class="w-full h-full grid place-items-center text-[#5e6675]">Link YouTube belum diatur.</div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
</section>

<section class="section-wrap py-12 md:py-16 relative" style="background-color: #f8fafc;">
    <div class="rounded-[2.5rem] border border-black/5 shadow-2xl bg-white p-8 md:p-12 relative overflow-hidden z-10">
        <div class="absolute inset-0 opacity-[0.12] z-0" style="background-image: url('<?php echo e(asset('images/pattern-bg.jpg')); ?>'); background-repeat: repeat; background-size: 350px;"></div>
        <div class="absolute top-0 left-0 w-80 h-80 opacity-[0.06] rounded-full blur-3xl z-0" style="background: #ff8c3a;"></div>
        
        <div class="relative text-center mb-12 z-10" data-aos="fade-up">
            <p class="inline-block px-4 py-2 rounded-full bg-[#ff8c3a]/20 text-[#ff8c3a] text-xs font-bold uppercase tracking-widest mb-4"><i class="fa-solid fa-hashtag mr-2" aria-hidden="true"></i>Media Sosial</p>
            <h2 class="font-display text-5xl md:text-7xl text-[#252756] font-black leading-tight">Instagram<span class="text-[#E55836]"> BEM</span></h2>
            <p class="mt-6 text-[#252756]/80 text-sm md:text-base">Beberapa kiriman terbaru dari Instagram BEM Kabinet NawaSena.</p>
        </div>

        <div class="relative grid md:grid-cols-3 gap-7 mt-12 z-10">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $instagramPosts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                <article class="group relative rounded-3xl overflow-hidden border border-black/10 shadow-lg shadow-black/5 hover:shadow-[0_20px_50px_rgba(255,140,58,0.15)] hover:border-[#ff8c3a]/30 bg-white/80 backdrop-blur-sm transition duration-500 flex flex-col h-full" data-aos="zoom-in" data-aos-delay="<?php echo e($loop->index * 80); ?>">
                    <!-- Header -->
                    <div class="h-12 px-5 flex items-center justify-between border-b border-black/5 bg-black/5 group-hover:bg-black/10 transition">
                        <div class="flex items-center gap-3">
                            <div class="w-6 h-6 rounded-full bg-[#FABA3B] shadow-lg"></div>
                            <span class="text-xs font-black text-[#252756] uppercase tracking-wide"><?php echo e($post->author_name ?: 'bemnawasena'); ?></span>
                        </div>
                        <span class="text-[10px] px-3 py-1 rounded-full bg-[#E55836] text-[#252756] font-bold uppercase">Kiriman</span>
                    </div>

                    <!-- Image - Portrait 4:5 -->
                    <a href="<?php echo e($post->link_post); ?>" target="_blank" rel="noopener" class="block overflow-hidden flex-shrink-0 bg-[#252756] relative group/image">
                        <img src="<?php echo e($post->display_thumbnail_url ?: 'https://placehold.co/1080x1350/png'); ?>" alt="<?php echo e(\Illuminate\Support\Str::limit(strip_tags($post->caption ?: 'Kiriman Instagram BEM'), 100)); ?>" loading="lazy" decoding="async" class="w-full aspect-[4/5] object-contain transition duration-500 brightness-75 group-hover/image:brightness-100">
                        <div class="absolute inset-0 bg-[#252756]/70 opacity-0 group-hover/image:opacity-100 transition duration-500 flex items-center justify-center">
                            <i class="fa-brands fa-instagram text-4xl text-white" aria-hidden="true"></i>
                        </div>
                    </a>

                    <!-- Content -->
                    <div class="px-5 py-5 flex flex-col flex-grow relative z-10">
                        <!-- Caption -->
                        <p class="text-sm font-black text-[#252756] line-clamp-2 mb-3 group-hover:text-[#E55836] transition"><?php echo e(\Illuminate\Support\Str::limit($post->caption, 85)); ?></p>
                        
                        <!-- Description -->
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($post->description): ?>
                        <p class="text-xs text-[#252756]/70 flex-grow line-clamp-3 mb-4 leading-relaxed"><?php echo e($post->description); ?></p>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        <!-- CTA Button -->
                        <a href="<?php echo e($post->link_post); ?>" target="_blank" rel="noopener" class="inline-block px-5 py-3 rounded-xl bg-[#E55836] text-[#252756] text-xs font-black uppercase tracking-wide hover:shadow-lg hover:shadow-[#E55836]/50 transition duration-300 text-center w-full transform hover:scale-105">Lihat di Instagram →</a>
                    </div>
                </article>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <div class="md:col-span-3 text-center text-[#252756]/70 py-12">Belum ada post Instagram.</div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
</section>

<section id="berita" class="section-wrap py-12 md:py-16" style="background: rgba(37,39,86,0.08);">
    <div class="rounded-[2.5rem] border border-white/10 shadow-2xl backdrop-blur-xl bg-[#252756]/90 p-8 md:p-12 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-80 h-80 opacity-[0.08] rounded-full blur-3xl" style="background: #FABA3B;"></div>
        
        <div class="relative text-center mb-12" data-aos="fade-up">
            <p class="inline-block px-4 py-2 rounded-full bg-[#E55836]/20 text-[#E55836] text-xs font-bold uppercase tracking-widest mb-4"><i class="fa-regular fa-newspaper mr-2" aria-hidden="true"></i>Informasi Terkini</p>
            <h2 class="font-display text-5xl md:text-7xl text-[#FABA3B] font-black leading-tight">Berita<span class="text-[#E55836]"> Terkini</span></h2>
            <p class="mt-6 text-[#f5e8c8]/85 text-sm md:text-base">Pantau agenda, sorotan kegiatan, dan kabar terbaru dari BEM.</p>
        </div>

        <div class="relative grid md:grid-cols-3 gap-7 mt-12">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $beritaTerkini; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $artikel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                <article class="group relative rounded-3xl overflow-hidden border-2 border-white/20 shadow-xl shadow-[#252756]/20 hover:shadow-[0_20px_60px_rgba(229,88,54,0.22)] hover:border-[#FABA3B]/40 transition duration-500 bg-[#252756]/75" data-aos="fade-up" data-aos-delay="<?php echo e($loop->index * 100); ?>">
                    <div class="h-52 bg-[#252756] grid place-items-center relative overflow-hidden">
                        <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition duration-500" style="background: rgba(229,88,54,0.1);"></div>
                        <img src="<?php echo e($artikel->gambar_cover ? asset('storage/' . $artikel->gambar_cover) : ($setting?->logo ? asset('storage/' . $setting->logo) : 'https://placehold.co/400x300/png')); ?>" alt="<?php echo e($artikel->judul); ?>" loading="lazy" decoding="async" class="w-full h-full <?php echo e($artikel->gambar_cover ? 'object-cover' : 'object-contain p-8'); ?> shadow-lg group-hover:scale-105 transition duration-500">
                    </div>

                    <div class="p-6 relative z-10">
                        <div class="flex items-center gap-2 mb-3 flex-wrap">
                            <span class="inline-flex px-3 py-1 rounded-full bg-[#FABA3B] text-[#252756] text-[10px] font-black uppercase tracking-wider"><?php echo e($artikel->kategori); ?></span>
                        </div>

                        <h3 class="text-lg md:text-xl font-black text-[#FABA3B] leading-snug group-hover:text-[#E55836] transition"><?php echo e(\Illuminate\Support\Str::limit($artikel->judul, 52)); ?></h3>
                        <p class="mt-3 text-sm text-[#f5e8c8]/82 leading-relaxed"><?php echo e(\Illuminate\Support\Str::limit($artikel->ringkasan ?: strip_tags($artikel->konten), 115)); ?></p>

                        <div class="mt-5 pt-4 border-t border-white/10 flex items-center justify-between text-xs text-[#f5e8c8]/72 font-medium">
                            <span><?php echo e($artikel->penulis ?: 'BEM Kabinet NawaSena'); ?></span>
                            <span class="text-[#FABA3B]"><?php echo e(optional($artikel->published_at)->translatedFormat('d M Y')); ?></span>
                        </div>
                    </div>
                </article>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <div class="md:col-span-3 text-center text-white/60 py-12">Belum ada berita terbit.</div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <div class="relative text-center mt-12" data-aos="fade-up">
            <a href="<?php echo e(route('berita.index')); ?>" class="inline-flex px-8 py-4 rounded-xl bg-[#FABA3B] text-[#252756] font-black uppercase tracking-wide shadow-lg shadow-[#E55836]/40 hover:shadow-[0_20px_40px_rgba(229,88,54,0.5)] transition hover:scale-105">Baca Berita Lainnya →</a>
        </div>
    </div>
</section>

<section id="artikel" class="section-wrap py-12 md:py-16 relative" style="background-color: #f8fafc;">
    <div class="rounded-[2.5rem] border border-black/5 shadow-2xl bg-white p-8 md:p-12 relative overflow-hidden z-10">
        <div class="absolute inset-0 opacity-[0.12] z-0" style="background-image: url('<?php echo e(asset('images/pattern-bg.jpg')); ?>'); background-repeat: repeat; background-size: 350px;"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 opacity-[0.06] rounded-full blur-3xl z-0" style="background: #E55836;"></div>
        
        <div class="relative text-center mb-12 z-10" data-aos="fade-up">
            <p class="inline-block px-4 py-2 rounded-full bg-[#FABA3B]/20 text-[#FABA3B] text-xs font-bold uppercase tracking-widest mb-4"><i class="fa-regular fa-lightbulb mr-2" aria-hidden="true"></i>Edukasi & Inspirasi</p>
            <h2 class="font-display text-5xl md:text-7xl text-[#FABA3B] font-black leading-tight">Artikel<span class="text-[#E55836]"> Terbaru</span></h2>
            <p class="mt-6 text-[#FABA3B] font-semibold text-sm md:text-base">Bacaan ringan, inspiratif, dan edukatif untuk mahasiswa.</p>
        </div>

        <div class="relative grid md:grid-cols-3 gap-7 mt-12">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $artikelTerbaru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $artikel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                <article class="group relative rounded-3xl overflow-hidden border-2 border-white/20 shadow-xl shadow-[#252756]/20 hover:shadow-[0_20px_60px_rgba(229,88,54,0.2)] hover:border-[#E55836]/40 transition duration-500 bg-[#252756]/90" data-aos="fade-up" data-aos-delay="<?php echo e($loop->index * 100); ?>">
                    <div class="h-52 bg-[#252756] grid place-items-center relative overflow-hidden">
                        <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition duration-500" style="background: rgba(37,39,86,0.18);"></div>
                        <img src="<?php echo e($artikel->gambar_cover ? asset('storage/' . $artikel->gambar_cover) : ($setting?->logo ? asset('storage/' . $setting->logo) : 'https://placehold.co/400x300/png')); ?>" alt="<?php echo e($artikel->judul); ?>" loading="lazy" decoding="async" class="w-full h-full <?php echo e($artikel->gambar_cover ? 'object-cover' : 'object-contain p-8'); ?> shadow-lg group-hover:scale-105 transition duration-500">
                    </div>

                    <div class="p-6 relative z-10">
                        <div class="flex items-center gap-2 mb-3 flex-wrap">
                            <span class="inline-flex px-3 py-1 rounded-full bg-[#E55836] text-white text-[10px] font-black uppercase tracking-wider"><?php echo e($artikel->kategori); ?></span>
                            <span class="inline-flex px-3 py-1 rounded-full bg-[#FABA3B] text-[#252756] text-[10px] font-bold uppercase tracking-wide">Artikel</span>
                        </div>

                        <h3 class="text-lg md:text-xl font-black text-white leading-snug group-hover:text-[#FABA3B] transition"><?php echo e(\Illuminate\Support\Str::limit($artikel->judul, 52)); ?></h3>
                        <p class="mt-3 text-sm text-white/85 leading-relaxed"><?php echo e(\Illuminate\Support\Str::limit($artikel->ringkasan ?: strip_tags($artikel->konten), 115)); ?></p>

                        <div class="mt-5 pt-4 border-t border-white/10 flex items-center justify-between text-xs text-white/75 font-medium">
                            <span><?php echo e($artikel->penulis ?: 'BEM Kabinet NawaSena'); ?></span>
                            <span class="text-[#E55836]"><?php echo e(optional($artikel->published_at)->translatedFormat('d M Y')); ?></span>
                        </div>
                    </div>
                </article>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <div class="md:col-span-3 text-center text-white/60 py-12">Belum ada artikel terbit.</div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <div class="relative text-center mt-12" data-aos="fade-up">
            <a href="<?php echo e(route('artikel.index')); ?>" class="inline-flex px-8 py-4 rounded-xl bg-[#E55836] text-[#252756] font-black uppercase tracking-wide shadow-lg shadow-[#E55836]/40 hover:shadow-[0_20px_40px_rgba(229,88,54,0.5)] transition hover:scale-105">Baca Artikel Lainnya →</a>
        </div>
    </div>
</section>

<section x-data="{
    activeDep: null,
    previousDocumentOverflow: null,
    init() {
        this.$watch('activeDep', (value) => {
            const root = document.documentElement;
            if (value) {
                if (this.previousDocumentOverflow === null) this.previousDocumentOverflow = root.style.overflow;
                root.style.overflow = 'hidden';
                this.$nextTick(() => this.$refs.departmentDialog?.focus());
            } else if (this.previousDocumentOverflow !== null) {
                root.style.overflow = this.previousDocumentOverflow;
                this.previousDocumentOverflow = null;
            }
        });
    },
    closeDepartment() { this.activeDep = null; },
}" class="section-wrap py-12 md:py-24 relative" id="anggota" style="background-color: #ffffff;">
    <div class="absolute inset-0 opacity-[0.12] z-0" style="background-image: url('<?php echo e(asset('images/pattern-bg.jpg')); ?>'); background-repeat: repeat; background-size: 350px;"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <!-- Header -->
        <div class="mb-12 text-center" data-aos="fade-up">
            <p class="inline-block px-4 py-2 rounded-full bg-[#ffe08a]/20 text-[#FABA3B] text-xs font-bold uppercase tracking-widest mb-4"><i class="fa-solid fa-people-group mr-2" aria-hidden="true"></i>Tim Kami</p>
            <h2 class="font-display text-5xl md:text-7xl text-[#252756] font-black leading-tight">Anggota<span class="text-[#E55836]"> BEM</span></h2>
        </div>

        <?php
            // Group anggota by departemen. Those without departemen will go to 'Pengurus Inti'
            $groupedAnggota = $anggota->groupBy(function($item) {
                return $item->departemen ?: 'Pengurus Inti';
            });
        ?>

        <!-- Department Cards Grid (Visible when no department is selected) -->
        <div x-show="!activeDep" x-transition:enter="transition ease-out duration-500" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" class="member-department-grid grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-5 relative z-10">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $groupedAnggota; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $depName => $members): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                <button type="button" @click="activeDep = <?php echo \Illuminate\Support\Js::from($depName)->toHtml() ?>" :aria-expanded="activeDep === <?php echo \Illuminate\Support\Js::from($depName)->toHtml() ?>" aria-haspopup="dialog" class="member-department-card w-full cursor-pointer group relative rounded-2xl overflow-hidden shadow-xl border border-black/10 aspect-[4/3] flex items-end p-4 bg-white hover:shadow-2xl hover:border-[#FABA3B] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#FABA3B]" data-aos="fade-up" data-aos-delay="<?php echo e($loop->index * 100); ?>">
                    <!-- Group Photo -->
                    <img src="<?php echo e((isset($departemenModels[$depName]) && $departemenModels[$depName]->foto) ? Storage::url($departemenModels[$depName]->foto) : asset('images/bem.png')); ?>" class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition duration-700" loading="lazy" decoding="async" alt="<?php echo e($depName); ?>">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#252756]/90 via-[#252756]/40 to-transparent"></div>
                    <div class="relative z-10 w-full text-center">
                        <h3 class="text-lg md:text-xl font-black text-white group-hover:text-[#FABA3B] transition shadow-black drop-shadow-md"><?php echo e($depName); ?></h3>
                        <p class="text-white/90 text-xs mt-1 font-bold"><?php echo e($members->count()); ?> Anggota</p>
                    </div>
                </button>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>

        <div x-show="activeDep" x-cloak x-transition.opacity role="dialog" aria-modal="true" aria-labelledby="department-dialog-title" class="member-dialog-overlay fixed inset-0 z-[80] flex items-center justify-center bg-[#18212e]/72 p-4 backdrop-blur-sm" @click.self="closeDepartment()" @keydown.escape.window.prevent="closeDepartment()">
            <div x-ref="departmentDialog" tabindex="-1" x-transition class="member-dialog-panel flex max-h-[80vh] w-full max-w-2xl flex-col overflow-hidden rounded-3xl border border-black/10 bg-white shadow-2xl">
                <div class="flex items-center justify-between gap-4 border-b border-black/10 px-5 py-4 md:px-7">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-widest text-[#E55836]">Daftar Anggota</p>
                        <h3 id="department-dialog-title" class="mt-1 text-xl font-black text-[#252756] md:text-2xl" x-text="activeDep"></h3>
                    </div>
                    <button type="button" @click="closeDepartment()" aria-label="Tutup daftar anggota" class="grid h-11 w-11 shrink-0 place-items-center rounded-full border border-black/10 text-[#252756] transition hover:bg-[#FABA3B]/20 focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#FABA3B]">
                        <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                    </button>
                </div>

                <div class="overflow-y-auto overscroll-contain p-4 md:p-6">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $groupedAnggota; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $depName => $members): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <?php
                            $orderedMembers = $members->sortBy(function ($member) {
                                $jabatan = \Illuminate\Support\Str::lower($member->jabatan ?? '');
                                return \Illuminate\Support\Str::contains($jabatan, ['menteri', 'kepala']) ? 0 : 1;
                            });
                        ?>
                        <ul x-show="activeDep === <?php echo \Illuminate\Support\Js::from($depName)->toHtml() ?>" class="space-y-3">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $orderedMembers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                                <li class="flex items-center gap-3 rounded-2xl border border-black/5 bg-[#f8fafc] p-3">
                                    <img src="<?php echo e($item->foto ? asset('storage/' . $item->foto) : 'https://placehold.co/96x96/png'); ?>" alt="" loading="lazy" decoding="async" class="h-12 w-12 shrink-0 rounded-full border-2 border-[#ffe08a]/60 object-cover">
                                    <div class="min-w-0">
                                        <p class="truncate font-bold text-[#252756]"><?php echo e($item->nama); ?></p>
                                        <p class="mt-0.5 text-sm text-[#252756]/75"><?php echo e($item->jabatan); ?></p>
                                    </div>
                                </li>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </ul>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-wrap py-12 md:py-16 relative" style="background-color: #f8fafc;">
    <div class="rounded-[2.5rem] border border-black/5 shadow-2xl bg-white p-8 md:p-12 relative overflow-hidden z-10">
        <div class="absolute inset-0 opacity-[0.12] z-0" style="background-image: url('<?php echo e(asset('images/pattern-bg.jpg')); ?>'); background-repeat: repeat; background-size: 350px;"></div>
        <div class="mb-8 relative z-10" data-aos="fade-up">
            <p class="inline-block px-4 py-2 rounded-full bg-[#FABA3B]/20 text-[#252756] text-xs font-bold uppercase tracking-widest mb-4"><i class="fa-regular fa-calendar-days mr-2" aria-hidden="true"></i>Jadwal Kegiatan</p>
            <h2 class="font-display text-5xl md:text-7xl text-[#252756] font-black leading-tight">Kalender<span class="text-[#E55836]"> Kegiatan</span></h2>
        </div>
        <div id="calendar" class="mt-8 relative z-10 [&_.fc]:border-0 [&_.fc-toolbar-title]:text-[#252756] [&_.fc-button-primary]:bg-[#FABA3B] [&_.fc-button-primary]:border-transparent [&_.fc-button-primary]:text-[#252756] [&_.fc-button-primary:hover]:bg-[#ffe08a] [&_.fc-button-primary:hover]:text-[#252756] [&_.fc-button-primary:hover]:shadow-lg [&_.fc-button-primary:hover]:shadow-[#E55836]/40 [&_.fc-button-primary.fc-button-active]:bg-[#E55836] [&_.fc-button-primary.fc-button-active]:text-white [&_.fc-button-primary.fc-button-active]:shadow-lg [&_.fc-button-primary.fc-button-active]:shadow-[#E55836]/50 [&_.fc-daygrid-day]:border-black/5 [&_.fc-daygrid-day.fc-day-other]:bg-black/5 [&_.fc-daygrid-day.fc-day-today]:bg-[#FABA3B]/15 [&_.fc-col-header-cell]:border-black/5 [&_.fc-col-header-cell]:bg-black/5 [&_.fc-col-header-cell]:text-[#252756] [&_.fc-col-header-cell-cushion]:text-[#252756] [&_.fc-daygrid-day-number]:text-[#252756] [&_.fc-event]:bg-[#FABA3B] [&_.fc-event]:border-[#FABA3B] [&_.fc-event-title]:font-bold [&_.fc-event-title]:text-[#252756]"></div>
    </div>
</section>


<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const calendarEl = document.getElementById('calendar');
        if (!calendarEl || !window.FullCalendar) return;

        const calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            locale: 'id',
            height: 'auto',
            events: <?php echo json_encode($kalenderEvents, 15, 512) ?>,
            eventClick: function(info) {
                const desc = info.event.extendedProps.deskripsi || 'Tidak ada deskripsi';
                const tipe = info.event.extendedProps.tipe || '-';
                alert(info.event.title + "\nTipe: " + tipe + "\n" + desc);
            }
        });

        calendar.render();
    });
</script>
<?php $__env->stopPush(); ?>





<?php echo $__env->make('layouts.public-bem', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\bem\resources\views/beranda/index.blade.php ENDPATH**/ ?>