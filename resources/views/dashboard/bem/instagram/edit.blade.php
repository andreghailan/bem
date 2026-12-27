@extends('layouts.app')
@section('title', 'Edit Instagram Post')
@section('page-title', 'Edit Instagram Post')

@section('content')
<div class="max-w-3xl mx-auto" x-data="igFetch()" @load="checkCredentials">
    <!-- Preview Section -->
    <div x-show="thumbnail" class="card mb-6 overflow-hidden bg-white">
        <div class="flex flex-col lg:flex-row gap-6 p-6">
            <!-- Image Preview -->
            <div class="flex-shrink-0">
                <img :src="thumbnail" alt="preview" class="w-full lg:w-80 h-auto aspect-square object-contain rounded-xl shadow-lg border border-gray-200 bg-gray-50">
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
        <form method="POST" action="{{ route('dashboard.instagram-posts.update', $item) }}" class="space-y-6 p-6">
            @csrf
            @method('PUT')
            
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Instagram Link</label>
                <input type="url" name="link_post" x-model="linkPost" @change="fetchDataAuto()" value="{{ old('link_post', $item->link_post) }}" placeholder="https://www.instagram.com/p/..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent" required>
                <div class="mt-2 flex flex-wrap items-center gap-3">
                    <p class="text-xs text-gray-500">Perbarui thumbnail untuk post ini tanpa mengubah link.</p>
                    <button type="button" @click="fetchDataAuto()" :disabled="fetching" class="px-3 py-1.5 rounded-lg bg-indigo-100 hover:bg-indigo-200 disabled:opacity-50 text-indigo-700 text-xs font-semibold transition">
                        <i class="fa-solid fa-rotate mr-1" :class="{ 'fa-spin': fetching }"></i>
                        <span x-text="fetching ? 'Mengambil data...' : 'Ambil Ulang Data Instagram'"></span>
                    </button>
                </div>
                <p x-show="fetchError" x-text="fetchError" class="text-xs text-red-600 mt-2" role="alert"></p>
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
                    <select name="urutan" value="{{ old('urutan', $item->urutan) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        <option value="1" {{ $item->urutan == 1 ? 'selected' : '' }}>1 - Pertama</option>
                        <option value="2" {{ $item->urutan == 2 ? 'selected' : '' }}>2 - Kedua</option>
                        <option value="3" {{ $item->urutan == 3 ? 'selected' : '' }}>3 - Ketiga</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Author</label>
                    <input type="text" name="author_name" :value="authorName" value="{{ old('author_name', $item->author_name) }}" placeholder="Nama author" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Thumbnail URL</label>
                <input type="url" name="thumbnail_url" :value="thumbnail" value="{{ old('thumbnail_url', $item->display_thumbnail_url) }}" placeholder="https://..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent text-xs break-all">
                <p class="text-xs text-gray-500 mt-1">URL gambar Instagram (auto-filled dari link atau edit manual)</p>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Caption / Judul</label>
                <input type="text" name="caption" :value="caption" value="{{ old('caption', $item->caption) }}" placeholder="Judul post Instagram" maxlength="700" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                <p class="text-xs text-gray-500 mt-1">Maks 700 karakter</p>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi Lengkap</label>
                <textarea name="description" :value="description" placeholder="Deskripsi lengkap tentang post ini..." rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent resize-none">{{ old('description', $item->description) }}</textarea>
                <p class="text-xs text-gray-500 mt-1">Opsional, maks 5000 karakter</p>
            </div>

            <div class="flex gap-3 pt-4 border-t border-gray-200">
                <button type="submit" class="flex-1 px-6 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg transition">Update Post</button>
                <a href="{{ route('dashboard.instagram-posts.index') }}" class="flex-1 px-6 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold rounded-lg text-center transition">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function igFetch() {
    return {
        linkPost: @js(old('link_post', $item->link_post)),
        thumbnail: @js(old('thumbnail_url', $item->display_thumbnail_url)),
        caption: @js(old('caption', $item->caption)),
        description: @js(old('description', $item->description)),
        authorName: @js(old('author_name', $item->author_name)),
        fetching: false,
        fetchError: '',
        
        async checkCredentials(){
            this.hasCredentials = false;
        },
        
        async fetchDataAuto(){
            this.fetchError = '';
            if (!this.linkPost.trim()) {
                this.thumbnail = '';
                this.fetchError = 'Link Instagram belum diisi.';
                return;
            }
            this.fetching = true;
            await this.fetchData();
        },
        
        async fetchData(){
            try{
                const res = await fetch(@js(route('dashboard.instagram.fetch')), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                    },
                    body: JSON.stringify({link_post: this.linkPost})
                });
                const data = await res.json();
                if(!res.ok){
                    this.fetchError = data.error || 'Gagal mengambil data Instagram. Coba lagi atau periksa link post.';
                    return;
                }
                this.thumbnail = data.thumbnail_url || '';
                this.caption = data.caption || '';
                this.description = data.description || '';
                this.authorName = data.author_name || '';
                if (!this.thumbnail) {
                    this.fetchError = 'Instagram tidak mengembalikan thumbnail untuk post ini.';
                }
            } catch(e){
                console.error(e);
                this.fetchError = 'Gagal menghubungi layanan pengambil data. Coba lagi.';
            } finally{
                this.fetching = false;
            }
        }
    }
}
</script>
@endpush
