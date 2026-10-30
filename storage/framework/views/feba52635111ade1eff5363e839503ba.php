

<?php $__env->startSection('title', $proker->judul . ' - Program Kerja'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-[#f8fafc] pt-28 pb-16 relative">
    <section class="max-w-4xl mx-auto px-4 md:px-6 relative">
        <div class="rounded-[2.5rem] border border-black/5 shadow-2xl bg-white p-8 md:p-12 relative overflow-hidden z-10">
            <!-- Batik Background inside container -->
            <div class="absolute inset-0 opacity-[0.12] z-0" style="background-image: url('<?php echo e(asset('images/pattern-bg.jpg')); ?>'); background-repeat: repeat; background-size: 350px;"></div>
            
            <div class="relative z-10">
                <a href="<?php echo e(route('beranda')); ?>#program-kerja" class="inline-flex items-center gap-2 text-sm font-bold text-[#E55836] hover:text-[#FABA3B] transition mb-6">
                    ← Kembali ke beranda
                </a>

                <h1 class="font-display text-4xl md:text-5xl text-[#252756] font-black leading-tight"><?php echo e($proker->judul); ?></h1>
                
                <div class="flex items-center gap-4 mt-6 pb-6 border-b border-black/5">
                    <div class="w-10 h-10 rounded-full bg-[#E55836]/20 text-[#E55836] grid place-items-center font-bold">
                        <i class="fa-solid fa-briefcase"></i>
                    </div>
                    <div>
                        <p class="font-bold text-[#252756] text-sm"><?php echo e($proker->departemen); ?></p>
                        <p class="text-xs text-[#252756]/60 font-medium uppercase"><?php echo e($proker->status); ?></p>
                    </div>
                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($proker->gambar): ?>
                    <img src="<?php echo e(asset('storage/' . $proker->gambar)); ?>" alt="<?php echo e($proker->judul); ?>" class="w-full h-[400px] object-cover rounded-3xl mt-8 shadow-lg border border-black/5">
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <article class="prose prose-slate max-w-none mt-10 bg-white/80 backdrop-blur-sm rounded-3xl border border-black/5 p-6 md:p-10 shadow-sm">
                    <?php echo $proker->konten; ?>

                </article>
            </div>
        </div>
    </section>
</div>
<?php $__env->stopSection(); ?>



<?php echo $__env->make('layouts.public-bem', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\bem\resources\views/proker/show.blade.php ENDPATH**/ ?>