@extends('layouts.app')
@section('title', $aspirasi->title)
@section('page-title', 'Detail Aspirasi')

@section('content')
<div class="max-w-5xl mx-auto">
    <a href="{{ route('dashboard.aspirasi.index') }}" class="text-sm text-gray-400 hover:text-gray-600 flex items-center gap-1 mb-5">
        <i class="fa-solid fa-chevron-left"></i>
        Kembali ke daftar
    </a>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-5">
            <!-- Header card -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                <div class="flex items-center gap-2 mb-3">
                    <span class="text-sm px-3 py-1 rounded-full {{ $aspirasi->status_color }}">{{ $aspirasi->status_label }}</span>
                    <span class="text-sm text-gray-400">{{ $aspirasi->created_at->format('d M Y, H:i') }}</span>
                    <span class="text-sm text-gray-400 ml-auto">{{ $aspirasi->views_count }} ðŸ‘ Â· {{ $aspirasi->likes_count }} ðŸ‘</span>
                </div>
                <h1 class="text-xl font-bold text-gray-900 dark:text-white mb-2">{{ $aspirasi->title }}</h1>
                <div class="flex flex-wrap gap-1.5 mb-4">
                    @foreach($aspirasi->tags as $tag)
                        <span class="text-xs bg-amber-50 text-amber-700 px-2 py-0.5 rounded-full">#{{ $tag->tag_name }}</span>
                    @endforeach
                </div>
                <div class="prose prose-sm max-w-none text-gray-700 dark:text-gray-300 whitespace-pre-wrap">{{ $aspirasi->body }}</div>
            </div>

            <!-- Media -->
            @if($aspirasi->media->count())
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                <h3 class="font-semibold text-gray-700 dark:text-gray-200 mb-3">Lampiran Media</h3>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                    @foreach($aspirasi->media as $media)
                    <a href="{{ asset('storage/'.$media->file_path) }}" target="_blank" class="block rounded-xl overflow-hidden aspect-video bg-gray-100">
                        <img src="{{ asset('storage/'.$media->file_path) }}" class="w-full h-full object-cover hover:scale-105 transition-transform" alt="">
                    </a>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Replies list -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                <h3 class="font-semibold text-gray-700 dark:text-gray-200 mb-4">Semua Balasan ({{ $aspirasi->allReplies->count() }})</h3>
                @forelse($aspirasi->allReplies->sortBy('created_at') as $reply)
                <div class="flex gap-3 mb-5 @if($reply->is_official) bg-indigo-50 dark:bg-indigo-900/20 -mx-4 px-4 py-3 rounded-xl @endif">
                    <div class="w-8 h-8 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center text-xs font-bold shrink-0 overflow-hidden">
                        @if($reply->user && $reply->user->avatar)
                            <img src="{{ asset('storage/'.$reply->user->avatar) }}" class="w-full h-full object-cover">
                        @else
                            {{ strtoupper(substr($reply->display_name, 0, 1)) }}
                        @endif
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-0.5">
                            <span class="text-sm font-semibold text-gray-800 dark:text-gray-200">{{ $reply->display_name }}</span>
                            @if($reply->is_official)
                                <span class="text-xs bg-indigo-600 text-white px-1.5 py-0.5 rounded-md">ðŸ› Pemerintah</span>
                            @endif
                            <span class="text-xs text-gray-400">{{ $reply->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-sm text-gray-600 dark:text-gray-400 whitespace-pre-wrap">{{ $reply->body }}</p>
                    </div>
                </div>
                @empty
                <p class="text-sm text-gray-400 text-center py-4">Belum ada balasan</p>
                @endforelse
            </div>

            <!-- Official Reply Form -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                <h3 class="font-semibold text-gray-700 dark:text-gray-200 mb-4">Balas Resmi Pemerintah</h3>
                <form method="POST" action="{{ route('dashboard.aspirasi.reply', $aspirasi) }}">
                    @csrf
                    <textarea name="body" rows="4" required placeholder="Tulis balasan resmi..." class="form-input mb-3 @error('body') border-red-400 @enderror">{{ old('body') }}</textarea>
                    @error('body') <p class="text-xs text-red-500 mb-2">{{ $message }}</p> @enderror
                    <button type="submit" class="btn-primary">Kirim Balasan Resmi ðŸ›</button>
                </form>
            </div>
        </div>

        <!-- Right Sidebar -->
        <div class="space-y-5">
            <!-- Status Update -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-5">
                <h3 class="font-semibold text-gray-700 dark:text-gray-200 mb-3">Ubah Status</h3>
                <form method="POST" action="{{ route('dashboard.aspirasi.updateStatus', $aspirasi) }}">
                    @csrf @method('PATCH')
                    <select name="status" class="form-input mb-3">
                        <option value="pending" {{ $aspirasi->status === 'pending' ? 'selected' : '' }}>â³ Pending</option>
                        <option value="in_progress" {{ $aspirasi->status === 'in_progress' ? 'selected' : '' }}>ðŸ”„ Diproses</option>
                        <option value="resolved" {{ $aspirasi->status === 'resolved' ? 'selected' : '' }}>âœ… Selesai</option>
                        <option value="irrelevant" {{ $aspirasi->status === 'irrelevant' ? 'selected' : '' }}>âŒ Tidak Relevan</option>
                    </select>
                    <button type="submit" class="btn-primary w-full">Simpan Status</button>
                </form>
            </div>

            <!-- Submitter Info -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-5">
                <h3 class="font-semibold text-gray-700 dark:text-gray-200 mb-3">Informasi Pengirim</h3>
                @if($aspirasi->is_anonymous)
                    <p class="text-sm text-gray-400 italic">Anonim</p>
                @elseif($aspirasi->user)
                    <div class="flex items-center gap-3">
                        <img src="{{ $aspirasi->user->avatar_url }}" class="w-10 h-10 rounded-full object-cover shrink-0">
                        <div>
                            <p class="font-medium text-sm text-gray-800 dark:text-gray-200">{{ $aspirasi->user->name }}</p>
                            <p class="text-xs text-gray-400">{{ $aspirasi->user->email }}</p>
                        </div>
                    </div>
                @else
                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ $aspirasi->guest_name ?? 'Tamu' }}</p>
                @endif
            </div>

            <!-- Meta -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-5">
                <h3 class="font-semibold text-gray-700 dark:text-gray-200 mb-3">Statistik</h3>
                <dl class="space-y-2 text-sm">
                    <div class="flex justify-between"><dt class="text-gray-400">Dilihat</dt><dd class="font-medium text-gray-700 dark:text-gray-300">{{ number_format($aspirasi->views_count) }}x</dd></div>
                    <div class="flex justify-between"><dt class="text-gray-400">Disukai</dt><dd class="font-medium text-gray-700 dark:text-gray-300">{{ $aspirasi->likes_count }} orang</dd></div>
                    <div class="flex justify-between"><dt class="text-gray-400">Balasan</dt><dd class="font-medium text-gray-700 dark:text-gray-300">{{ $aspirasi->allReplies->count() }}</dd></div>
                    <div class="flex justify-between"><dt class="text-gray-400">Dibuat</dt><dd class="font-medium text-gray-700 dark:text-gray-300">{{ $aspirasi->created_at->format('d M Y') }}</dd></div>
                </dl>
            </div>

            <!-- Link to public portal -->
            <a href="{{ route('portal.show', $aspirasi) }}" target="_blank" class="flex items-center gap-2 text-sm text-indigo-600 hover:text-indigo-700 p-4 bg-indigo-50 rounded-xl transition-colors">
                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                Lihat di Portal Publik
            </a>
        </div>
    </div>
</div>
@endsection
