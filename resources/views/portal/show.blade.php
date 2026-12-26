@extends('layouts.public-bem')
@section('title', $aspirasi->title)

@push('meta')
<meta property="og:title" content="{{ $aspirasi->title }}">
<meta property="og:description" content="{{ Str::limit(strip_tags($aspirasi->body), 160) }}">
@if($aspirasi->media->first())
<meta property="og:image" content="{{ asset('storage/'.$aspirasi->media->first()->file_path) }}">
@endif
<meta property="og:url" content="{{ request()->fullUrl() }}">
<meta property="og:type" content="article">
@endpush

@section('content')
<!-- Dark Hero Section -->
<section class="relative pt-32 pb-32 bg-[#252756] overflow-hidden">
    <!-- Background Pattern -->
    <div class="absolute inset-0 opacity-[0.05]" style="background-image: url('{{ asset('images/pattern-bg.jpg') }}'); background-repeat: repeat; background-size: 350px;"></div>
    <!-- Gradient Overlay -->
    <div class="absolute inset-0 bg-gradient-to-t from-[#252756] to-transparent"></div>

    <div class="max-w-5xl mx-auto px-4 lg:px-6 relative z-10">
        <a href="{{ route('portal.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-white/70 hover:text-[#FABA3B] transition mb-8">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Aspirasi
        </a>

        <div class="flex items-center gap-2 mb-4 flex-wrap">
            <span class="text-[10px] font-black uppercase tracking-widest px-3 py-1 rounded-md {{ str_contains($aspirasi->status_color, 'yellow') ? 'bg-[#FABA3B] text-[#252756]' : (str_contains($aspirasi->status_color, 'blue') ? 'bg-white text-[#252756]' : 'bg-emerald-500 text-white') }}">
                {{ $aspirasi->status_label }}
            </span>
            <span class="text-sm font-medium text-white/60 ml-2"><i class="fa-regular fa-clock mr-1"></i> {{ $aspirasi->created_at->format('d F Y, H:i') }}</span>
        </div>

        <h1 class="text-3xl md:text-4xl lg:text-5xl font-black text-white leading-tight mb-6">
            {{ $aspirasi->title }}
        </h1>
        
        <div class="flex items-center gap-4 text-white/80">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center font-bold text-sm border border-white/20">
                    {{ strtoupper(substr($aspirasi->display_name, 0, 1)) }}
                </div>
                <span class="font-medium text-sm">Oleh <span class="text-white">{{ $aspirasi->display_name }}</span></span>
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
                    <div class="prose prose-lg max-w-none text-[#252756]/80 whitespace-pre-wrap leading-relaxed">{{ $aspirasi->body }}</div>
                    
                    @if($aspirasi->tags->count())
                    <div class="mt-8 pt-6 border-t border-black/5 flex flex-wrap gap-2">
                        @foreach($aspirasi->tags as $tag)
                        <a href="{{ route('portal.index', ['tag' => $tag->tag_name]) }}" class="text-[10px] font-bold uppercase tracking-wider px-3 py-1.5 bg-slate-100 text-[#252756]/60 rounded-lg hover:bg-[#252756]/10 hover:text-[#252756] transition-colors">#{{ $tag->tag_name }}</a>
                        @endforeach
                    </div>
                    @endif
                </div>

                <!-- Media Gallery -->
                @if($aspirasi->media->count())
                <div class="bg-white rounded-3xl shadow-xl shadow-black/5 border border-black/5 p-6 md:p-8">
                    <h3 class="font-bold text-[#252756] mb-5 text-lg flex items-center gap-2">
                        <i class="fa-solid fa-paperclip text-[#FABA3B]"></i> Lampiran Bukti
                    </h3>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                        @foreach($aspirasi->media as $media)
                        <a href="{{ asset('storage/'.$media->file_path) }}" target="_blank" class="rounded-2xl overflow-hidden block aspect-square bg-gray-100 group relative border border-black/5">
                            <img src="{{ asset('storage/'.$media->file_path) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/30 transition-colors flex items-center justify-center">
                                <i class="fa-solid fa-expand text-white opacity-0 group-hover:opacity-100 transition-opacity text-2xl drop-shadow-md"></i>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Replies -->
                <div class="bg-white rounded-3xl shadow-xl shadow-black/5 border border-black/5 p-6 md:p-8">
                    <h3 class="font-bold text-[#252756] mb-6 text-lg flex items-center gap-2">
                        <i class="fa-solid fa-comments text-[#E55836]"></i> Tanggapan ({{ $aspirasi->allReplies->count() }})
                    </h3>
                    
                    <div class="space-y-6">
                        @forelse($aspirasi->allReplies->sortBy('created_at') as $reply)
                        <div class="flex gap-4 @if($reply->is_official) p-5 bg-[#FABA3B]/10 border border-[#FABA3B]/30 rounded-2xl @else border-b border-black/5 pb-6 last:border-0 last:pb-0 @endif">
                            <div class="w-10 h-10 rounded-full flex items-center justify-center text-sm font-bold shrink-0 overflow-hidden {{ $reply->is_official ? 'bg-[#252756] text-white shadow-md' : 'bg-slate-100 text-[#252756]/60 border border-black/5' }}">
                                @if($reply->user && $reply->user->avatar)
                                    <img src="{{ asset('storage/'.$reply->user->avatar) }}" class="w-full h-full object-cover">
                                @else
                                    {{ strtoupper(substr($reply->display_name, 0, 1)) }}
                                @endif
                            </div>
                            <div class="flex-1">
                                <div class="flex justify-between items-start mb-1">
                                    <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-2">
                                        <span class="font-bold text-[#252756]">{{ $reply->display_name }}</span>
                                        @if($reply->is_official)
                                            <span class="text-[10px] font-black uppercase tracking-wider bg-[#E55836] text-white px-2 py-0.5 rounded-full inline-flex items-center gap-1"><i class="fa-solid fa-check-circle"></i> Pemerintah BEM</span>
                                        @endif
                                    </div>
                                    <span class="text-xs font-medium text-[#252756]/40">{{ $reply->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="text-sm text-[#252756]/70 whitespace-pre-wrap leading-relaxed mt-2">{{ $reply->body }}</p>
                                
                                <form method="POST" action="{{ route('portal.reply.like', $reply) }}" class="mt-3 like-form">
                                    @csrf
                                    <button type="submit" class="text-xs font-bold text-[#252756]/40 hover:text-[#E55836] transition-colors flex items-center gap-1.5 group">
                                        <i class="like-icon fa-solid fa-heart {{ $reply->likes_count > 0 ? 'text-[#E55836]' : 'group-hover:text-[#E55836]' }}"></i> <span class="like-count">{{ $reply->likes_count ?? 0 }}</span> Suka
                                    </button>
                                </form>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-10 bg-slate-50 rounded-2xl border border-dashed border-black/10">
                            <i class="fa-regular fa-comments text-4xl text-[#252756]/20 mb-3"></i>
                            <p class="text-[#252756]/50 text-sm font-medium">Belum ada tanggapan. Jadilah yang pertama memberikan solusi!</p>
                        </div>
                        @endforelse
                    </div>

                    <!-- Reply form -->
                    <div class="mt-8 pt-6 border-t border-black/5">
                        <h4 class="font-bold text-[#252756] mb-4">Tulis Tanggapan Anda</h4>
                        <form method="POST" action="{{ route('portal.reply', $aspirasi) }}">
                            @csrf
                            @guest
                            <div class="mb-4">
                                <input type="text" name="guest_name" placeholder="Nama Anda (Opsional)" class="w-full border border-black/10 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-[#FABA3B] bg-[#f8fafc] transition-colors">
                            </div>
                            @endguest
                            <div class="mb-4">
                                <textarea name="body" rows="4" required placeholder="Tuliskan pendapat atau masukan Anda di sini..." class="w-full border border-black/10 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-[#FABA3B] bg-[#f8fafc] transition-colors resize-none @error('body') border-red-400 @enderror"></textarea>
                                @error('body')<p class="text-xs text-red-500 mt-1 font-medium">{{ $message }}</p>@enderror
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
                    <form method="POST" action="{{ route('portal.like', $aspirasi) }}" class="relative z-10 like-form">
                        @csrf
                        <button type="submit" id="like-btn" class="w-full flex flex-col items-center gap-3 group">
                            <div class="like-icon w-20 h-20 rounded-full bg-slate-50 border border-black/5 flex items-center justify-center text-4xl group-hover:scale-110 group-hover:bg-[#FABA3B]/20 group-hover:border-[#FABA3B]/30 group-hover:-translate-y-1 transition-all duration-300 shadow-sm cursor-pointer" aria-hidden="true">
                                <i class="fa-solid fa-thumbs-up"></i>
                            </div>
                            <div>
                                <span class="like-count block font-black text-3xl text-[#252756]">{{ $aspirasi->likes_count }}</span>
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
                        @php $url = urlencode(request()->fullUrl()); $title = urlencode($aspirasi->title); @endphp
                        <a href="https://wa.me/?text={{ $url }}" target="_blank" class="flex flex-col items-center justify-center py-3 rounded-xl bg-green-50 hover:bg-green-500 hover:text-white transition-all text-green-600 font-bold group border border-green-100 hover:border-green-500">
                            <i class="fa-brands fa-whatsapp text-2xl group-hover:scale-110 transition-transform"></i>
                        </a>
                        <a href="https://twitter.com/intent/tweet?text={{ $title }}&url={{ $url }}" target="_blank" class="flex flex-col items-center justify-center py-3 rounded-xl bg-blue-50 hover:bg-sky-500 hover:text-white transition-all text-sky-500 font-bold group border border-blue-100 hover:border-sky-500">
                            <i class="fa-brands fa-twitter text-2xl group-hover:scale-110 transition-transform"></i>
                        </a>
                        <a href="https://t.me/share/url?url={{ $url }}&text={{ $title }}" target="_blank" class="flex flex-col items-center justify-center py-3 rounded-xl bg-blue-50 hover:bg-blue-500 hover:text-white transition-all text-blue-600 font-bold group border border-blue-100 hover:border-blue-500">
                            <i class="fa-brands fa-telegram text-2xl group-hover:scale-110 transition-transform"></i>
                        </a>
                    </div>
                </div>

                <!-- Stats -->
                <div class="bg-[#252756] rounded-3xl p-6 text-white shadow-xl shadow-[#252756]/20 relative overflow-hidden group">
                    <div class="absolute inset-0 opacity-10 pointer-events-none group-hover:opacity-20 transition-opacity duration-500" style="background-image: url('{{ asset('images/pattern-bg.jpg') }}'); background-repeat: repeat; background-size: 350px;"></div>
                    <div class="relative z-10">
                        <h3 class="font-bold text-white/80 mb-5 text-[11px] uppercase tracking-wider flex items-center gap-2 border-b border-white/10 pb-3">
                            <i class="fa-solid fa-chart-pie text-[#FABA3B]"></i> Statistik Laporan
                        </h3>
                        <dl class="space-y-4 text-sm">
                            <div class="flex justify-between items-center"><dt class="text-white/60 font-medium text-xs">Total Dilihat</dt><dd class="font-black text-[#FABA3B] text-lg">{{ number_format($aspirasi->views_count) }}x</dd></div>
                            <div class="flex justify-between items-center"><dt class="text-white/60 font-medium text-xs">Total Dukungan</dt><dd class="font-black text-[#FABA3B] text-lg">{{ $aspirasi->likes_count }}</dd></div>
                            <div class="flex justify-between items-center"><dt class="text-white/60 font-medium text-xs">Total Tanggapan</dt><dd class="font-black text-[#FABA3B] text-lg">{{ $aspirasi->allReplies->count() }}</dd></div>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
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
@endpush


