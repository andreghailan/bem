
<?php $__env->startSection('title', 'LENTERA - Layanan Tanggap Aspirasi Mahasiswa'); ?>

<?php $__env->startSection('content'); ?>
<!-- Hero Section (Cinematic Dark Theme matching Beranda) -->
<section class="relative overflow-hidden pt-32 pb-24">
    <!-- Background Image -->
    <div class="absolute inset-0 z-0 bg-[#0F172A]">
        <img src="<?php echo e(asset('bem.png')); ?>" alt="Background LENTERA" class="w-full h-full object-cover object-center opacity-40">
        <!-- Overlay Gradients -->
        <div class="absolute inset-0 bg-gradient-to-b from-[#0F172A]/90 via-[#0F172A]/80 to-[#0F172A] z-10"></div>
        
        <!-- Cinematic Film Grain / Noise Texture Overlay -->
        <svg class="absolute inset-0 w-full h-full opacity-[0.25] mix-blend-overlay z-10 pointer-events-none">
            <filter id="noiseFilter">
                <feTurbulence type="fractalNoise" baseFrequency="0.85" numOctaves="3" stitchTiles="stitch"/>
            </filter>
            <rect width="100%" height="100%" filter="url(#noiseFilter)"/>
        </svg>
    </div>

    <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-20">
        <div class="text-center max-w-3xl mx-auto">
            <div class="inline-flex items-center gap-3 px-4 py-2 rounded-lg bg-white/5 backdrop-blur-sm border border-white/10 mb-6">
                <span class="relative flex h-2 w-2">
                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[#FABA3B] opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-2 w-2 bg-[#FABA3B]"></span>
                </span>
                <span class="text-white/80 text-xs font-bold tracking-widest uppercase">Portal Aspirasi Publik</span>
            </div>
            
            <h1 class="text-white font-display text-5xl md:text-6xl font-black tracking-tight leading-[1.1] mb-6">
                SUARA KAMU, <br/>
                <span class="text-[#FABA3B]">ARAH GERAK KITA.</span>
            </h1>
            
            <p class="text-slate-300 text-lg leading-relaxed font-medium mb-10">
                <strong>LENTERA</strong> (Layanan Tanggap Aspirasi Mahasiswa) adalah ruang resmi untuk mengawal gagasan, kritik, dan keluhan agar didengar dan ditindaklanjuti.
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="<?php echo e(route('portal.create')); ?>" class="w-full sm:w-auto px-8 py-3.5 rounded-lg text-sm font-bold bg-[#FABA3B] text-[#0F172A] hover:bg-white transition-colors flex items-center justify-center gap-2">
                    <i class="fa-solid fa-pen-nib"></i> Buat Laporan Baru
                </a>
                <a href="#daftar-aspirasi" class="w-full sm:w-auto px-8 py-3.5 rounded-lg text-sm font-bold text-white border border-white/20 hover:bg-white/10 transition-colors flex items-center justify-center gap-2">
                    <i class="fa-solid fa-list-ul"></i> Lihat Laporan
                </a>
            </div>
        </div>
        
        <!-- Stats Bar Overlaying the bottom of hero -->
        <div class="mt-16 grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="bg-white/5 backdrop-blur-md border border-white/10 p-6 rounded-2xl text-center">
                <p class="text-xs font-bold text-white/50 uppercase tracking-widest mb-2">Semua Laporan</p>
                <p class="font-display text-4xl font-black text-white"><?php echo e(number_format($portalStats['total'])); ?></p>
            </div>
            <div class="bg-white/5 backdrop-blur-md border border-[#FABA3B]/30 p-6 rounded-2xl text-center">
                <p class="text-xs font-bold text-[#FABA3B]/80 uppercase tracking-widest mb-2">Direspon</p>
                <p class="font-display text-4xl font-black text-[#FABA3B]"><?php echo e(number_format($portalStats['responded'])); ?></p>
            </div>
            <div class="bg-white/5 backdrop-blur-md border border-red-500/30 p-6 rounded-2xl text-center">
                <p class="text-xs font-bold text-red-400 uppercase tracking-widest mb-2">Menunggu</p>
                <p class="font-display text-4xl font-black text-red-400"><?php echo e(number_format($portalStats['waiting'])); ?></p>
            </div>
            <div class="bg-white/5 backdrop-blur-md border border-emerald-500/30 p-6 rounded-2xl text-center">
                <p class="text-xs font-bold text-emerald-400 uppercase tracking-widest mb-2">Tuntas</p>
                <p class="font-display text-4xl font-black text-emerald-400"><?php echo e(number_format($portalStats['resolved'])); ?></p>
            </div>
        </div>
    </div>
</section>

<!-- Content Section (Clean Light Theme) -->
<div class="bg-[#f8fafc] py-16 relative">
    <div class="absolute inset-0 opacity-[0.06] pointer-events-none mix-blend-multiply" style="background-image: url('<?php echo e(asset('images/pattern-bg.jpg')); ?>'); background-repeat: repeat; background-size: 350px;"></div>
    
    <div class="max-w-7xl mx-auto px-4 md:px-6 relative z-10">
        
        <!-- Alur Penanganan -->
        <div class="mb-20">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-black text-[#0F172A]">Alur Penanganan</h2>
                <p class="text-sm text-[#0F172A]/60 mt-2 font-medium">Transparan di setiap proses. Kami pastikan suaramu terdengar.</p>
            </div>
            
            <div class="relative max-w-5xl mx-auto">
                <div class="hidden md:block absolute top-1/2 left-0 w-full h-0.5 bg-[#0F172A]/10 -translate-y-1/2 z-0"></div>
                
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 md:gap-4 relative z-10">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = [
                        ['Tulis Laporan', 'Sampaikan aspirasi dengan detail & bukti.', 'fa-pen'],
                        ['Verifikasi BEM', 'BEM memvalidasi laporan kamu.', 'fa-clipboard-check'],
                        ['Tindak Lanjut', 'Diteruskan ke biro/pihak terkait.', 'fa-paper-plane'],
                        ['Selesai & Tuntas', 'Status diperbarui menjadi tuntas.', 'fa-flag-checkered'],
                    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <div class="bg-white md:bg-transparent border border-black/5 md:border-none p-5 md:p-0 rounded-2xl flex flex-row md:flex-col items-center md:text-center gap-5 md:gap-0">
                        <div class="w-14 h-14 md:w-16 md:h-16 shrink-0 rounded-full bg-white border-4 border-[#f8fafc] shadow-md text-[#0F172A] flex items-center justify-center font-black md:mx-auto relative z-10 text-xl">
                            <i class="fa-solid <?php echo e($step[2]); ?>"></i>
                            <span class="absolute -top-1 -right-1 w-6 h-6 rounded-full bg-[#FABA3B] text-[#0F172A] flex items-center justify-center text-[11px] font-black border-2 border-white"><?php echo e($idx + 1); ?></span>
                        </div>
                        <div class="text-left md:text-center mt-0 md:mt-5">
                            <h3 class="font-bold text-[#0F172A] text-sm md:text-base"><?php echo e($step[0]); ?></h3>
                            <p class="text-xs text-[#0F172A]/60 mt-1.5 leading-relaxed"><?php echo e($step[1]); ?></p>
                        </div>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            </div>
        </div>

        <hr class="border-black/5 mb-16">

        <!-- Daftar Aspirasi Section -->
        <div id="daftar-aspirasi" class="scroll-mt-32">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-2">
                <div>
                    <h2 class="text-3xl font-black text-[#252756]">Daftar Aspirasi</h2>
                    <p class="text-sm text-[#252756]/60 mt-1">Suara mahasiswa yang masuk ke meja kami.</p>
                </div>
                
                <form method="GET" class="relative w-full md:w-72">
                    <input type="hidden" name="sort" value="<?php echo e(request('sort', 'terbaru')); ?>">
                    <i class="fa-solid fa-search absolute left-4 top-1/2 -translate-y-1/2 text-[#252756]/40"></i>
                    <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="Cari aspirasi..." class="w-full pl-11 pr-4 py-2.5 rounded-xl border border-black/10 bg-white text-sm focus:outline-none focus:border-[#E55836] transition-colors">
                </form>
            </div>

            <!-- Tabs -->
            <div class="flex flex-wrap gap-2 mb-8 border-b border-black/5 pb-4">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = [
                    ['sort'=>'terbaru','label'=>'Terbaru'],
                    ['sort'=>'terpopuler','label'=>'Terpopuler'],
                    ['sort'=>'trending','label'=>'Sedang Hangat'],
                    ['sort'=>'belum_dibalas','label'=>'Belum Direspon'],
                    ['sort'=>'selesai','label'=>'Selesai'],
                ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                <a href="<?php echo e(request()->fullUrlWithQuery(['sort' => $tab['sort']])); ?>"
                    class="px-4 py-2 rounded-lg text-xs font-bold transition-all border <?php echo e(request('sort', 'terbaru') === $tab['sort'] ? 'bg-[#252756] text-white border-[#252756]' : 'bg-transparent text-[#252756]/60 border-transparent hover:bg-black/5 hover:text-[#252756]'); ?>">
                    <?php echo e($tab['label']); ?>

                </a>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>

            <!-- 3-Column Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $aspirasi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $asp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                <article class="bg-white rounded-2xl border border-black/10 p-6 hover:shadow-xl hover:-translate-y-1 hover:border-[#E55836]/30 transition-all duration-300 flex flex-col h-full group">
                    <div class="flex justify-between items-start mb-4">
                        <span class="text-[10px] font-black uppercase tracking-widest px-2.5 py-1 rounded-md <?php echo e(str_contains($asp->status_color, 'yellow') ? 'bg-[#FABA3B]/20 text-[#252756]' : (str_contains($asp->status_color, 'blue') ? 'bg-[#252756]/10 text-[#252756]' : 'bg-emerald-500/10 text-emerald-600')); ?>">
                            <?php echo e($asp->status_label); ?>

                        </span>
                        <div class="flex items-center gap-3 text-xs font-bold text-[#252756]/50">
                            <span title="Dukungan"><i class="fa-solid fa-chevron-up text-[#E55836]"></i> <?php echo e($asp->likes_count); ?></span>
                            <span title="Komentar"><i class="fa-solid fa-comment-dots text-[#FABA3B]"></i> <?php echo e($asp->replies_count); ?></span>
                        </div>
                    </div>

                    <h3 class="font-bold text-xl text-[#252756] mb-3 leading-snug group-hover:text-[#E55836] transition-colors line-clamp-2">
                        <a href="<?php echo e(route('portal.show', $asp)); ?>" class="absolute inset-0 z-0"></a>
                        <?php echo e($asp->title); ?>

                    </h3>
                    
                    <p class="text-sm text-[#252756]/70 leading-relaxed line-clamp-3 mb-5 flex-1 relative z-10">
                        <?php echo e(Str::limit(strip_tags($asp->body), 120)); ?>

                    </p>

                    <div class="flex flex-wrap gap-2 mb-5 relative z-10">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $asp->tags->take(2); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <a href="<?php echo e(request()->fullUrlWithQuery(['tag' => $tag->tag_name])); ?>" class="text-[10px] font-bold px-2 py-1 bg-slate-100 text-[#252756]/60 rounded-md hover:bg-[#252756]/10 transition-colors">#<?php echo e($tag->tag_name); ?></a>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>

                    <div class="pt-4 border-t border-black/5 mt-auto flex items-center justify-between relative z-10">
                        <span class="text-xs text-[#252756]/50 font-medium flex items-center"><i class="fa-regular fa-clock mr-1"></i> <?php echo e($asp->created_at->diffForHumans()); ?></span>
                        <a href="<?php echo e(route('portal.show', $asp)); ?>" class="text-xs font-bold text-[#E55836] hover:text-[#252756] transition-colors inline-flex items-center gap-1.5">
                            Baca Selengkapnya <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </article>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <div class="col-span-full text-center py-20 bg-white border border-dashed border-black/10 rounded-2xl">
                    <i class="fa-solid fa-folder-open text-4xl text-[#252756]/20 mb-4"></i>
                    <p class="text-lg font-bold text-[#252756]">Aspirasi tidak ditemukan.</p>
                    <p class="text-sm text-[#252756]/60 mt-1">Coba gunakan kata kunci lain atau jadilah yang pertama membuat laporan.</p>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <div class="mt-10">
                <?php echo e($aspirasi->withQueryString()->links()); ?>

            </div>

            <!-- Topik Populer & CTA (Bottom Area) -->
            <div class="mt-16 grid lg:grid-cols-2 gap-6">
                <!-- Trending Tags -->
                <div class="bg-white rounded-2xl border border-black/10 p-6 flex flex-col justify-center">
                    <h3 class="font-bold text-[#252756] mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-fire text-[#FABA3B]"></i> Topik Populer
                    </h3>
                    <div class="flex flex-wrap gap-2">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $popularTags; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <a href="<?php echo e(request()->fullUrlWithQuery(['tag' => $tag->tag_name])); ?>"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border <?php echo e(request('tag') === $tag->tag_name ? 'bg-[#252756] border-[#252756] text-white' : 'bg-slate-50 border-black/5 text-[#252756]/70 hover:border-[#252756]/20'); ?> text-xs font-bold transition">
                            #<?php echo e($tag->tag_name); ?>

                            <span class="opacity-50 text-[10px]">(<?php echo e($tag->count); ?>)</span>
                        </a>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                </div>
                
                <!-- Call to Action -->
                <div class="bg-[#252756] rounded-2xl p-8 text-white relative overflow-hidden group shadow-lg flex flex-col justify-center">
                    <div class="absolute inset-0 opacity-[0.1]" style="background-image: url('<?php echo e(asset('images/pattern-bg.jpg')); ?>'); background-repeat: repeat; background-size: 350px;"></div>
                    <div class="relative z-10 sm:flex sm:items-center sm:justify-between gap-6">
                        <div>
                            <h3 class="font-black text-xl mb-2">Jangan Diam Saja.</h3>
                            <p class="text-sm text-white/70 leading-relaxed mb-4 sm:mb-0">
                                Jika ada fasilitas yang rusak atau kebijakan memberatkan, segera laporkan ke BEM!
                            </p>
                        </div>
                        <a href="<?php echo e(route('portal.create')); ?>" class="shrink-0 block text-center px-6 py-3 bg-[#FABA3B] hover:bg-white text-[#252756] font-bold rounded-xl transition-colors text-sm">
                            Buat Laporan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>



<?php echo $__env->make('layouts.public-bem', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\user\Documents\bem 2026\bem\resources\views/portal/index.blade.php ENDPATH**/ ?>