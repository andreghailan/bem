@extends('layouts.public-bem')
@section('title', 'Buat Aspirasi')

@section('content')
<div class="bg-[#f8fafc] pt-28 pb-16 relative">
    <div class="max-w-2xl mx-auto px-4 relative z-10">
        <div class="bg-white rounded-3xl shadow-xl border border-black/5 p-8 relative overflow-hidden">
            <!-- Batik Background -->
            <div class="absolute inset-0 opacity-[0.08] z-0 pointer-events-none" style="background-image: url('{{ asset('images/pattern-bg.jpg') }}'); background-repeat: repeat; background-size: 350px;"></div>
            
            <div class="relative z-10">
                <div class="text-center mb-8">
                    <div class="w-16 h-16 mx-auto bg-[#FABA3B]/20 text-[#E55836] rounded-full flex items-center justify-center mb-4">
                        <i class="fa-solid fa-pen-nib text-2xl"></i>
                    </div>
                    <h1 class="text-3xl font-black text-[#252756] uppercase tracking-wide">Buat Aspirasi</h1>
                    <p class="text-sm text-[#252756]/60 mt-2 font-medium">Sampaikan aspirasimu kepada kami. Semua laporan akan dibaca dan ditanggapi melalui LENTERA.</p>
                </div>
        @if($errors->any())
        <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-5 text-sm text-red-700">
            <ul class="list-disc list-inside space-y-0.5">
                @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('portal.store') }}" enctype="multipart/form-data" x-data="{
            isAnon: {{ auth()->check() ? 'false' : 'true' }},
            photos: [],
            tags: [],
            tagInput: '',
            addTag() {
                const t = this.tagInput.trim().toLowerCase().replace(/[^a-z0-9]/g, '');
                if (t && !this.tags.includes(t) && this.tags.length < 5) this.tags.push(t);
                this.tagInput = '';
            },
            removeTag(t) { this.tags = this.tags.filter(x => x !== t); },
            previewPhotos(event) {
                this.photos = [];
                Array.from(event.target.files).forEach(f => {
                    const reader = new FileReader();
                    reader.onload = e => this.photos.push(e.target.result);
                    reader.readAsDataURL(f);
                });
            }
        }">
            @csrf

            <!-- Judul -->
            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Judul Laporan <span class="text-red-500">*</span></label>
                <input type="text" name="title" value="{{ old('title') }}" required maxlength="255"
                       placeholder="Ringkasan singkat masalah/aspirasi Anda"
                       class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-amber-300 @error('title') border-red-400 @enderror">
                @error('title')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <!-- Isi -->
            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Isi Laporan <span class="text-red-500">*</span></label>
                <textarea name="body" rows="6" required
                          placeholder="Jelaskan permasalahan atau aspirasi Anda secara detail..."
                          class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-amber-300 resize-none @error('body') border-red-400 @enderror">{{ old('body') }}</textarea>
                @error('body')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <!-- Tags -->
            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Tag Topik <span class="text-gray-400 font-normal">(maks. 5)</span></label>
                <div class="flex flex-wrap gap-1.5 mb-2">
                    <template x-for="tag in tags" :key="tag">
                        <span class="inline-flex items-center gap-1 bg-amber-100 text-amber-700 px-2.5 py-1 rounded-full text-xs">#<span x-text="tag"></span>
                            <button type="button" @click="removeTag(tag)" :aria-label="'Hapus tag ' + tag" class="w-6 h-6 inline-flex items-center justify-center hover:text-red-500 ml-0.5"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
                            <input type="hidden" :name="'tags[]'" :value="tag">
                        </span>
                    </template>
                </div>
                <div class="flex gap-2">
                    <input type="text" x-model="tagInput" @keydown.enter.prevent="addTag" @keydown.comma.prevent="addTag"
                           placeholder="Ketik tag lalu Enter (misal: infrastruktur)"
                           class="flex-1 border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-300">
                    <button type="button" @click="addTag" class="min-h-11 px-3 py-2 bg-amber-100 text-amber-700 rounded-xl text-sm font-medium hover:bg-amber-200 transition-colors"><i class="fa-solid fa-plus mr-1" aria-hidden="true"></i>Tambah</button>
                </div>
                <p class="text-xs text-gray-400 mt-1">Contoh: jalan, pendidikan, air-bersih</p>
            </div>

            <!-- Foto -->
            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Foto Pendukung <span class="text-gray-400 font-normal">(maks. 3, jpg/png/webp)</span></label>
                <input type="file" name="photos[]" multiple accept="image/jpeg,image/png,image/webp" @change="previewPhotos($event)"
                       class="w-full border border-dashed border-gray-300 rounded-xl px-4 py-3 text-sm text-gray-500 file:mr-3 file:py-1.5 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-medium file:bg-amber-50 file:text-amber-700 hover:file:bg-amber-100 cursor-pointer">
                <div class="grid grid-cols-3 gap-2 mt-2" x-show="photos.length > 0">
                    <template x-for="src in photos">
                        <img :src="src" alt="Pratinjau foto pendukung" loading="lazy" decoding="async" class="rounded-xl object-cover aspect-video w-full">
                    </template>
                </div>
                @error('photos.*')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <!-- Anonim toggle -->
            <div class="mb-7 p-4 bg-gray-50 rounded-xl border border-gray-100">
                @auth
                <label class="flex items-center gap-3 cursor-pointer">
                    <div class="relative" x-data>
                        <input type="checkbox" name="is_anonymous" x-model="isAnon" class="sr-only">
                        <div class="w-10 h-5 rounded-full transition-colors" :class="isAnon ? 'bg-amber-500' : 'bg-gray-300'"></div>
                        <div class="absolute top-0.5 left-0.5 w-4 h-4 bg-white rounded-full shadow transition-transform" :class="isAnon ? 'translate-x-5' : ''"></div>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-700">Kirim sebagai Anonim</p>
                        <p class="text-xs text-gray-400" x-text="isAnon ? 'Nama kamu tidak akan ditampilkan' : 'Namamu akan ditampilkan publik'"></p>
                    </div>
                </label>
                @else
                <p class="text-sm text-gray-600">
                    <a href="{{ route('login') }}" class="text-amber-600 hover:text-amber-700 font-medium">Masuk</a> untuk mengirim atas nama Anda, atau laporan akan terkirim sebagai tamu.
                </p>
                <input type="hidden" name="is_anonymous" value="1">
                <div class="mt-2">
                    <input type="text" name="guest_name" value="{{ old('guest_name') }}" placeholder="Nama tampilan (opsional)"
                           class="w-full border border-gray-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-300">
                </div>
                @endauth
            </div>

            <button type="submit" class="w-full bg-[#FABA3B] hover:bg-[#ffe08a] text-[#252756] font-black py-4 rounded-xl transition duration-300 text-sm uppercase tracking-wider shadow-lg shadow-[#FABA3B]/30 hover:scale-105">
                <i class="fa-solid fa-paper-plane mr-2" aria-hidden="true"></i>Kirim aspirasi
            </button>
        </form>
        </div>
    </div>
</div>
</div>
@endsection


