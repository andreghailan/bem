
<?php $__env->startSection('title', 'Edit Instagram Post'); ?>
<?php $__env->startSection('page-title', 'Edit Instagram Post'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-3xl mx-auto" x-data="igFetch()" @load="checkCredentials">
    <!-- Preview Section -->
    <div x-show="thumbnail" class="card mb-6 overflow-hidden bg-white">
        <div class="flex flex-col lg:flex-row gap-6 p-6">
            <!-- Image Preview -->
            <div class="flex-shrink-0">
                <img :src="thumbnail" alt="preview" class="w-full lg:w-80 h-auto aspect-square object-cover rounded-xl shadow-lg border border-gray-200">
            </div>
            
            <!-- Info Preview -->
            <div class="flex-1 flex flex-col justify-between">
                <div>
                    <h3 class="text-sm font-semibold text-gray-400 uppercase tracking-wide mb-2">Preview</h3>
                    <h2 class="text-2xl font-bold text-gray-900 mb-2" x-text="caption"></h2>
                    <p class="text-gray-600 text-sm" x-text="description || 'No description'"></p>
                </div>
                <div class="pt-4 border-t border-gray-200">
                    <p class="text-xs text-gray-500">Author: <span class="font-semibold text-gray-700" x-text="authorName || 'Unknown'"></span></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Section -->
    <div class="card">
        <form method="POST" action="<?php echo e(route('dashboard.instagram-posts.update', $item)); ?>" class="space-y-6 p-6">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Instagram Link</label>
                <input type="url" name="link_post" x-model="linkPost" @change="fetchDataAuto()" value="<?php echo e(old('link_post', $item->link_post)); ?>" placeholder="https://www.instagram.com/p/..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent" required>
                <p class="text-xs text-gray-500 mt-1">Paste Instagram post link - data akan di-fetch ulang</p>
            </div>

            <div x-show="fetching" class="p-4 rounded-lg bg-blue-50 border border-blue-200">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-spinner fa-spin"></i>
                    <span class="text-sm font-medium text-blue-700">Mengambil data dari Instagram...</span>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Urutan (1-3)</label>
                    <select name="urutan" value="<?php echo e(old('urutan', $item->urutan)); ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        <option value="1" <?php echo e($item->urutan == 1 ? 'selected' : ''); ?>>1 - Pertama</option>
                        <option value="2" <?php echo e($item->urutan == 2 ? 'selected' : ''); ?>>2 - Kedua</option>
                        <option value="3" <?php echo e($item->urutan == 3 ? 'selected' : ''); ?>>3 - Ketiga</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Author</label>
                    <input type="text" name="author_name" :value="authorName" value="<?php echo e(old('author_name', $item->author_name)); ?>" placeholder="Nama author" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Thumbnail URL</label>
                <input type="url" name="thumbnail_url" :value="thumbnail" value="<?php echo e(old('thumbnail_url', $item->thumbnail_url)); ?>" placeholder="https://..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent text-xs break-all">
                <p class="text-xs text-gray-500 mt-1">URL gambar Instagram (auto-filled dari link atau edit manual)</p>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Caption / Judul</label>
                <input type="text" name="caption" :value="caption" value="<?php echo e(old('caption', $item->caption)); ?>" placeholder="Judul post Instagram" maxlength="700" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                <p class="text-xs text-gray-500 mt-1">Maks 700 karakter</p>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi Lengkap</label>
                <textarea name="description" :value="description" placeholder="Deskripsi lengkap tentang post ini..." rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent resize-none"><?php echo e(old('description', $item->description)); ?></textarea>
                <p class="text-xs text-gray-500 mt-1">Opsional, maks 5000 karakter</p>
            </div>

            <div class="flex gap-3 pt-4 border-t border-gray-200">
                <button type="submit" class="flex-1 px-6 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg transition">Update Post</button>
                <a href="<?php echo e(route('dashboard.instagram-posts.index')); ?>" class="flex-1 px-6 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold rounded-lg text-center transition">Batal</a>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
function igFetch() {
    return {
        linkPost: <?php echo \Illuminate\Support\Js::from(old('link_post', $item->link_post))->toHtml() ?>,
        thumbnail: <?php echo \Illuminate\Support\Js::from(old('thumbnail_url', $item->thumbnail_url))->toHtml() ?>,
        caption: <?php echo \Illuminate\Support\Js::from(old('caption', $item->caption))->toHtml() ?>,
        description: <?php echo \Illuminate\Support\Js::from(old('description', $item->description))->toHtml() ?>,
        authorName: <?php echo \Illuminate\Support\Js::from(old('author_name', $item->author_name))->toHtml() ?>,
        fetching: false,
        
        async checkCredentials(){
            this.hasCredentials = false;
        },
        
        async fetchDataAuto(){
            if (!this.linkPost.trim()) {
                this.thumbnail = '';
                return;
            }
            this.fetching = true;
            await this.fetchData();
        },
        
        async fetchData(){
            try{
                const res = await fetch(<?php echo \Illuminate\Support\Js::from(route('dashboard.instagram.fetch'))->toHtml() ?>, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                    },
                    body: JSON.stringify({link_post: this.linkPost})
                });
                const data = await res.json();
                if(res.ok){
                    this.thumbnail = data.thumbnail_url || '';
                    this.caption = data.caption || '';
                    this.description = data.description || '';
                    this.authorName = data.author_name || '';
                }
            } catch(e){
                console.error(e);
            } finally{
                this.fetching = false;
            }
        }
    }
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\bem\resources\views/dashboard/bem/instagram/edit.blade.php ENDPATH**/ ?>