@extends('layouts.public-bem')

@section('title', $artikel->judul)
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($artikel->ringkasan ?: $artikel->konten), 152))

@section('content')
<div class="bg-[#f8fafc] pt-28 pb-16 relative">
    <section class="max-w-4xl mx-auto px-4 md:px-6 relative">
        <div class="rounded-[2.5rem] border border-black/5 shadow-2xl bg-white p-8 md:p-12 relative overflow-hidden z-10">
            <!-- Batik Background inside container -->
            <div class="absolute inset-0 opacity-[0.12] z-0" style="background-image: url('{{ asset('images/pattern-bg.jpg') }}'); background-repeat: repeat; background-size: 350px;"></div>
            
            <div class="relative z-10">
                <a href="{{ route('artikel.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-[#E55836] hover:text-[#FABA3B] transition mb-6">
                    <i class="fa-solid fa-arrow-left text-xs" aria-hidden="true"></i> Kembali ke daftar artikel
                </a>

                <h1 class="font-display text-4xl md:text-5xl text-[#252756] font-bold leading-tight">{{ $artikel->judul }}</h1>
                
                <div class="flex items-center gap-4 mt-6 pb-6 border-b border-black/5">
                    <div class="w-10 h-10 rounded-full bg-[#FABA3B]/20 text-[#E55836] grid place-items-center font-bold">
                        <i class="fa-solid fa-user"></i>
                    </div>
                    <div>
                        <p class="font-bold text-[#252756] text-sm">{{ $artikel->penulis ?: 'Admin BEM' }}</p>
                        <p class="text-xs text-[#252756]/60 font-medium">{{ optional($artikel->published_at)->translatedFormat('d F Y') }}</p>
                    </div>
                    <div class="ml-auto">
                        <span class="inline-flex text-[10px] font-black px-3 py-1.5 rounded-full bg-[#FABA3B] text-[#252756] uppercase tracking-wider">{{ $artikel->kategori }}</span>
                    </div>
                </div>

                @if($artikel->gambar_cover)
                    <img src="{{ asset('storage/' . $artikel->gambar_cover) }}" alt="{{ $artikel->judul }}" loading="lazy" decoding="async" class="w-full h-[400px] object-cover rounded-3xl mt-8 shadow-lg border border-black/5">
                @endif

                <article class="prose prose-slate max-w-none mt-10 bg-white/80 backdrop-blur-sm rounded-3xl border border-black/5 p-6 md:p-10 shadow-sm">
                    {!! $artikel->konten !!}
                </article>

                @if($related->isNotEmpty())
                    <div class="mt-16 pt-10 border-t border-black/5">
                        <h2 class="font-display text-3xl font-black text-[#252756]">Artikel <span class="text-[#E55836]">Terkait</span></h2>
                        <div class="grid md:grid-cols-2 gap-5 mt-6">
                            @foreach($related as $item)
                                <a href="{{ route('artikel.show', $item->slug) }}" class="group block bg-white/80 backdrop-blur-md rounded-2xl border border-black/5 p-5 hover:shadow-xl hover:-translate-y-1 hover:border-[#FABA3B]/50 transition duration-300">
                                    <span class="text-[10px] font-black px-2 py-1 rounded bg-[#FABA3B]/20 text-[#E55836] uppercase tracking-wider">{{ $item->kategori }}</span>
                                    <h3 class="font-semibold text-[#252756] group-hover:text-[#E55836] mt-3 leading-snug">{{ $item->judul }}</h3>
                                    <p class="text-xs text-[#252756]/60 mt-2">{{ optional($item->published_at)->translatedFormat('d M Y') }}</p>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>
</div>
@endsection


