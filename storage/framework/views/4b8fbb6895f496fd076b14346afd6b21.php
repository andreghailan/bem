
<?php $__env->startSection('title', $aspirasi->title); ?>

<?php $__env->startPush('meta'); ?>
<meta property="og:title" content="<?php echo e($aspirasi->title); ?>">
<meta property="og:description" content="<?php echo e(Str::limit(strip_tags($aspirasi->body), 160)); ?>">
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($aspirasi->media->first()): ?>
<meta property="og:image" content="<?php echo e(asset('storage/'.$aspirasi->media->first()->file_path)); ?>">
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<meta property="og:url" content="<?php echo e(request()->fullUrl()); ?>">
<meta property="og:type" content="article">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<!-- Dark Hero Section -->
<section class="relative pt-32 pb-32 bg-[#252756] overflow-hidden">
    <!-- Background Pattern -->
    <div class="absolute inset-0 opacity-[0.05]" style="background-image: url('<?php echo e(asset('images/pattern-bg.jpg')); ?>'); background-repeat: repeat; background-size: 350px;"></div>
    <!-- Gradient Overlay -->
    <div class="absolute inset-0 bg-gradient-to-t from-[#252756] to-transparent"></div>

    <div class="max-w-5xl mx-auto px-4 lg:px-6 relative z-10">
        <a href="<?php echo e(route('portal.index')); ?>" class="inline-flex items-center gap-2 text-sm font-bold text-white/70 hover:text-[#FABA3B] transition mb-8">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Aspirasi
        </a>

        <div class="flex items-center gap-2 mb-4 flex-wrap">
            <span class="text-[10px] font-black uppercase tracking-widest px-3 py-1 rounded-md <?php echo e(str_contains($aspirasi->status_color, 'yellow') ? 'bg-[#FABA3B] text-[#252756]' : (str_contains($aspirasi->status_color, 'blue') ? 'bg-white text-[#252756]' : 'bg-emerald-500 text-white')); ?>">
                <?php echo e($aspirasi->status_label); ?>

            </span>
            <span class="text-sm font-medium text-white/60 ml-2"><i class="fa-regular fa-clock mr-1"></i> <?php echo e($aspirasi->created_at->format('d F Y, H:i')); ?></span>
        </div>

        <h1 class="text-3xl md:text-4xl lg:text-5xl font-black text-white leading-tight mb-6">
            <?php echo e($aspirasi->title); ?>

        </h1>
        
        <div class="flex items-center gap-4 text-white/80">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center font-bold text-sm border border-white/20">
                    <?php echo e(strtoupper(substr($aspirasi->display_name, 0, 1))); ?>

                </div>
                <span class="font-medium text-sm">Oleh <span class="text-white"><?php echo e($aspirasi->display_name); ?></span></span>
            </div>
        </div>
    </div>
</section>

<!-- Content Section -->
<section class="bg-[#f8fafc] pb-24 relative">
    <div class="max-w-5xl mx-auto px-4 lg:px-6 relative z-10 -mt-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Main Content -->
            <div class="lg:col-span-8 space-y-6">
                <!-- Card Utama -->
                <div class="bg-white rounded-3xl shadow-xl shadow-black/5 border border-black/5 p-6 md:p-8">
                    <div class="prose prose-lg max-w-none text-[#252756]/80 whitespace-pre-wrap leading-relaxed"><?php echo e($aspirasi->body); ?></div>
                    
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($aspirasi->tags->count()): ?>
                    <div class="mt-8 pt-6 border-t border-black/5 flex flex-wrap gap-2">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $aspirasi->tags; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <a href="<?php echo e(route('portal.index', ['tag' => $tag->tag_name])); ?>" class="text-[10px] font-bold uppercase tracking-wider px-3 py-1.5 bg-slate-100 text-[#252756]/60 rounded-lg hover:bg-[#252756]/10 hover:text-[#252756] transition-colors">#<?php echo e($tag->tag_name); ?></a>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <!-- Media Gallery -->
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($aspirasi->media->count()): ?>
                <div class="bg-white rounded-3xl shadow-xl shadow-black/5 border border-black/5 p-6 md:p-8">
                    <h3 class="font-bold text-[#252756] mb-5 text-lg flex items-center gap-2">
                        <i class="fa-solid fa-paperclip text-[#FABA3B]"></i> Lampiran Bukti
                    </h3>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $aspirasi->media; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $media): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <a href="<?php echo e(asset('storage/'.$media->file_path)); ?>" target="_blank" class="rounded-2xl overflow-hidden block aspect-square bg-gray-100 group relative border border-black/5">
                            <img src="<?php echo e(asset('storage/'.$media->file_path)); ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/30 transition-colors flex items-center justify-center">
                                <i class="fa-solid fa-expand text-white opacity-0 group-hover:opacity-100 transition-opacity text-2xl drop-shadow-md"></i>
                            </div>
                        </a>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <!-- Replies -->
                <div class="bg-white rounded-3xl shadow-xl shadow-black/5 border border-black/5 p-6 md:p-8">
                    <h3 class="font-bold text-[#252756] mb-6 text-lg flex items-center gap-2">
                        <i class="fa-solid fa-comments text-[#E55836]"></i> Tanggapan (<?php echo e($aspirasi->allReplies->count()); ?>)
                    </h3>
                    
                    <div class="space-y-6">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $aspirasi->allReplies->sortBy('created_at'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reply): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <div class="flex gap-4 <?php if($reply->is_official): ?> p-5 bg-[#FABA3B]/10 border border-[#FABA3B]/30 rounded-2xl <?php else: ?> border-b border-black/5 pb-6 last:border-0 last:pb-0 <?php endif; ?>">
                            <div class="w-10 h-10 rounded-full flex items-center justify-center text-sm font-bold shrink-0 overflow-hidden <?php echo e($reply->is_official ? 'bg-[#252756] text-white shadow-md' : 'bg-slate-100 text-[#252756]/60 border border-black/5'); ?>">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($reply->user && $reply->user->avatar): ?>
                                    <img src="<?php echo e(asset('storage/'.$reply->user->avatar)); ?>" class="w-full h-full object-cover">
                                <?php else: ?>
                                    <?php echo e(strtoupper(substr($reply->display_name, 0, 1))); ?>

                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            <div class="flex-1">
                                <div class="flex justify-between items-start mb-1">
                                    <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-2">
                                        <span class="font-bold text-[#252756]"><?php echo e($reply->display_name); ?></span>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($reply->is_official): ?>
                                            <span class="text-[10px] font-black uppercase tracking-wider bg-[#E55836] text-white px-2 py-0.5 rounded-full inline-flex items-center gap-1"><i class="fa-solid fa-check-circle"></i> Pemerintah BEM</span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                    <span class="text-xs font-medium text-[#252756]/40"><?php echo e($reply->created_at->diffForHumans()); ?></span>
                                </div>
                                <p class="text-sm text-[#252756]/70 whitespace-pre-wrap leading-relaxed mt-2"><?php echo e($reply->body); ?></p>
                                
                                <form method="POST" action="<?php echo e(route('portal.reply.like', $reply)); ?>" class="mt-3 like-form">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="text-xs font-bold text-[#252756]/40 hover:text-[#E55836] transition-colors flex items-center gap-1.5 group">
                                        <i class="like-icon fa-solid fa-heart <?php echo e($reply->likes_count > 0 ? 'text-[#E55836]' : 'group-hover:text-[#E55836]'); ?>"></i> <span class="like-count"><?php echo e($reply->likes_count ?? 0); ?></span> Suka
                                    </button>
                                </form>
                            </div>
                        </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <div class="text-center py-10 bg-slate-50 rounded-2xl border border-dashed border-black/10">
                            <i class="fa-regular fa-comments text-4xl text-[#252756]/20 mb-3"></i>
                            <p class="text-[#252756]/50 text-sm font-medium">Belum ada tanggapan. Jadilah yang pertama memberikan solusi!</p>
                        </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <!-- Reply form -->
                    <div class="mt-8 pt-6 border-t border-black/5">
                        <h4 class="font-bold text-[#252756] mb-4">Tulis Tanggapan Anda</h4>
                        <form method="POST" action="<?php echo e(route('portal.reply', $aspirasi)); ?>">
                            <?php echo csrf_field(); ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->guest()): ?>
                            <div class="mb-4">
                                <input type="text" name="guest_name" placeholder="Nama Anda (Opsional)" class="w-full border border-black/10 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-[#FABA3B] bg-[#f8fafc] transition-colors">
                            </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <div class="mb-4">
                                <textarea name="body" rows="4" required placeholder="Tuliskan pendapat atau masukan Anda di sini..." class="w-full border border-black/10 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-[#FABA3B] bg-[#f8fafc] transition-colors resize-none <?php $__errorArgs = ['body'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"></textarea>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['body'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs text-red-500 mt-1 font-medium"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            <div class="flex justify-end">
                                <button type="submit" class="bg-[#252756] hover:bg-[#1a1c3f] text-white text-sm font-bold px-6 py-3 rounded-xl transition-colors shadow-lg shadow-[#252756]/20 flex items-center gap-2">
                                    <i class="fa-solid fa-paper-plane"></i> Kirim Tanggapan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-4 space-y-6">
                <!-- Like button -->
                <div class="bg-white rounded-3xl shadow-xl shadow-black/5 border border-black/5 p-8 text-center relative overflow-hidden group">
                    <div class="absolute inset-0 bg-gradient-to-br from-[#FABA3B]/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none"></div>
                    <form method="POST" action="<?php echo e(route('portal.like', $aspirasi)); ?>" class="relative z-10 like-form">
                        <?php echo csrf_field(); ?>
                        <button type="submit" id="like-btn" class="w-full flex flex-col items-center gap-3 group">
                            <div class="like-icon w-20 h-20 rounded-full bg-slate-50 border border-black/5 flex items-center justify-center text-4xl group-hover:scale-110 group-hover:bg-[#FABA3B]/20 group-hover:border-[#FABA3B]/30 group-hover:-translate-y-1 transition-all duration-300 shadow-sm cursor-pointer" aria-hidden="true">
                                <i class="fa-solid fa-thumbs-up"></i>
                            </div>
                            <div>
                                <span class="like-count block font-black text-3xl text-[#252756]"><?php echo e($aspirasi->likes_count); ?></span>
                                <span class="text-[10px] font-bold text-[#252756]/50 uppercase tracking-widest mt-1 block">Dukungan Mahasiswa</span>
                            </div>
                        </button>
                    </form>
                </div>

                <!-- Share -->
                <div class="bg-white rounded-3xl shadow-xl shadow-black/5 border border-black/5 p-6">
                    <h3 class="font-bold text-[#252756] mb-4 text-[11px] uppercase tracking-wider flex items-center gap-2">
                        <i class="fa-solid fa-share-nodes text-[#FABA3B]"></i> Bagikan Aspirasi Ini
                    </h3>
                    <div class="grid grid-cols-3 gap-3">
                        <?php $url = urlencode(request()->fullUrl()); $title = urlencode($aspirasi->title); ?>
                        <a href="https://wa.me/?text=<?php echo e($url); ?>" target="_blank" class="flex flex-col items-center justify-center py-3 rounded-xl bg-green-50 hover:bg-green-500 hover:text-white transition-all text-green-600 font-bold group border border-green-100 hover:border-green-500">
                            <i class="fa-brands fa-whatsapp text-2xl group-hover:scale-110 transition-transform"></i>
                        </a>
                        <a href="https://twitter.com/intent/tweet?text=<?php echo e($title); ?>&url=<?php echo e($url); ?>" target="_blank" class="flex flex-col items-center justify-center py-3 rounded-xl bg-blue-50 hover:bg-sky-500 hover:text-white transition-all text-sky-500 font-bold group border border-blue-100 hover:border-sky-500">
                            <i class="fa-brands fa-twitter text-2xl group-hover:scale-110 transition-transform"></i>
                        </a>
                        <a href="https://t.me/share/url?url=<?php echo e($url); ?>&text=<?php echo e($title); ?>" target="_blank" class="flex flex-col items-center justify-center py-3 rounded-xl bg-blue-50 hover:bg-blue-500 hover:text-white transition-all text-blue-600 font-bold group border border-blue-100 hover:border-blue-500">
                            <i class="fa-brands fa-telegram text-2xl group-hover:scale-110 transition-transform"></i>
                        </a>
                    </div>
                </div>

                <!-- Stats -->
                <div class="bg-[#252756] rounded-3xl p-6 text-white shadow-xl shadow-[#252756]/20 relative overflow-hidden group">
                    <div class="absolute inset-0 opacity-10 pointer-events-none group-hover:opacity-20 transition-opacity duration-500" style="background-image: url('<?php echo e(asset('images/pattern-bg.jpg')); ?>'); background-repeat: repeat; background-size: 350px;"></div>
                    <div class="relative z-10">
                        <h3 class="font-bold text-white/80 mb-5 text-[11px] uppercase tracking-wider flex items-center gap-2 border-b border-white/10 pb-3">
                            <i class="fa-solid fa-chart-pie text-[#FABA3B]"></i> Statistik Laporan
                        </h3>
                        <dl class="space-y-4 text-sm">
                            <div class="flex justify-between items-center"><dt class="text-white/60 font-medium text-xs">Total Dilihat</dt><dd class="font-black text-[#FABA3B] text-lg"><?php echo e(number_format($aspirasi->views_count)); ?>x</dd></div>
                            <div class="flex justify-between items-center"><dt class="text-white/60 font-medium text-xs">Total Dukungan</dt><dd class="font-black text-[#FABA3B] text-lg"><?php echo e($aspirasi->likes_count); ?></dd></div>
                            <div class="flex justify-between items-center"><dt class="text-white/60 font-medium text-xs">Total Tanggapan</dt><dd class="font-black text-[#FABA3B] text-lg"><?php echo e($aspirasi->allReplies->count()); ?></dd></div>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.like-form').forEach(form => {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn = form.querySelector('button[type="submit"]');
            const url = form.getAttribute('action');
            const csrf = form.querySelector('input[name="_token"]').value;
            const countSpan = form.querySelector('.like-count');
            const icon = form.querySelector('.like-icon');

            // Handle guest token for likes without login
            let guestToken = localStorage.getItem('guest_token');
            if (!guestToken) {
                guestToken = Math.random().toString(36).substring(2, 15);
                localStorage.setItem('guest_token', guestToken);
            }

            try {
                // Disable button during request
                btn.style.pointerEvents = 'none';
                btn.style.opacity = '0.7';

                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ guest_token: guestToken })
                });
                
                const data = await res.json();
                
                if (data.count !== undefined) {
                    // Update count
                    if (countSpan) countSpan.innerText = data.count;
                    
                    // Toggle colors based on liked state
                    if (icon) {
                        if (data.liked) {
                            if (icon.classList.contains('fa-heart')) {
                                icon.classList.add('text-[#E55836]');
                            } else {
                                icon.classList.add('bg-[#FABA3B]/20', 'border-[#FABA3B]/30');
                            }
                        } else {
                            if (icon.classList.contains('fa-heart')) {
                                icon.classList.remove('text-[#E55836]');
                            } else {
                                icon.classList.remove('bg-[#FABA3B]/20', 'border-[#FABA3B]/30');
                            }
                        }
                    }
                }
            } catch (err) {
                console.error('Error liking:', err);
            } finally {
                btn.style.pointerEvents = 'auto';
                btn.style.opacity = '1';
            }
        });
    });
});
</script>
<?php $__env->stopPush(); ?>



<?php echo $__env->make('layouts.public-bem', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\bem\resources\views/portal/show.blade.php ENDPATH**/ ?>