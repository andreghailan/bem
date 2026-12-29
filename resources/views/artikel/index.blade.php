@extends('layouts.public-bem')

@section('title', (($mode ?? 'artikel') === 'berita' ? 'Berita' : 'Artikel'))

@section('content')
<div class="bg-[#f8fafc] pt-28 pb-16 relative">
    <!-- Global page batik background if desired, but we will use the container style -->
    
    <section class="max-w-7xl mx-auto px-4 md:px-6 relative">
        <div class="rounded-[2.5rem] border border-black/5 shadow-2xl bg-white p-8 md:p-12 relative overflow-hidden z-10">
            <!-- Batik Background inside container -->
            <div class="absolute inset-0 opacity-[0.12] z-0" style="background-image: url('{{ asset('images/pattern-bg.jpg') }}'); background-repeat: repeat; background-size: 350px;"></div>
            
            <div class="relative z-10">
                <p class="inline-block px-4 py-2 rounded-full bg-[#FABA3B]/20 text-[#252756] text-xs font-bold uppercase tracking-widest mb-4"><i class="fa-solid fa-newspaper mr-1"></i> Informasi Terkini</p>
                <h1 class="font-display text-5xl md:text-6xl text-[#252756] font-bold leading-tight">{{ ($mode ?? 'artikel') === 'berita' ? 'Berita Terkini' : 'Artikel & Berita' }}</h1>
                <p class="mt-4 text-[#252756]/70 text-lg">Jelajahi informasi, berita, dan edukasi seputar BEM dan kampus.</p>

                <form method="GET" class="mt-10 grid md:grid-cols-12 gap-4">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="{{ ($mode ?? 'artikel') === 'berita' ? 'Cari berita...' : 'Cari artikel...' }}" class="md:col-span-6 rounded-2xl border border-black/10 px-5 py-4 bg-white/80 backdrop-blur-sm focus:outline-none focus:border-[#FABA3B] focus:ring-4 focus:ring-[#FABA3B]/20 transition">
                    <select name="kategori" class="md:col-span-4 rounded-2xl border border-black/10 px-5 py-4 bg-white/80 backdrop-blur-sm focus:outline-none focus:border-[#FABA3B] focus:ring-4 focus:ring-[#FABA3B]/20 transition">
                        <option value="">Semua kategori</option>
                        @foreach(['artikel', 'berita', 'pengumuman'] as $kategori)
                            <option value="{{ $kategori }}" @selected(request('kategori') === $kategori || (($mode ?? null) === 'berita' && $kategori === 'berita'))>{{ ucfirst($kategori) }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="md:col-span-2 rounded-2xl bg-[#FABA3B] text-[#252756] font-bold px-5 py-4 hover:bg-[#ffe08a] transition shadow-lg shadow-[#FABA3B]/30 hover:scale-105">Cari</button>
                </form>

                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 mt-12">
                    @forelse($artikel as $item)
                        <article class="group relative bg-white/80 backdrop-blur-md rounded-3xl border border-black/10 overflow-hidden shadow-lg hover:shadow-2xl hover:-translate-y-2 transition duration-500">
                            <div class="overflow-hidden h-56 relative">
                                <img src="{{ $item->gambar_cover ? asset('storage/' . $item->gambar_cover) : 'https://placehold.co/800x500/png' }}" alt="{{ $item->judul }}" loading="lazy" decoding="async" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                                <div class="absolute top-4 left-4">
                                    <span class="inline-flex text-[10px] font-black px-3 py-1.5 rounded-full bg-[#E55836] text-white uppercase tracking-wider shadow-lg">{{ $item->kategori }}</span>
                                </div>
                            </div>
                            <div class="p-6">
                                <h2 class="font-semibold text-xl text-[#252756] group-hover:text-[#E55836] transition leading-snug">{{ \Illuminate\Support\Str::limit($item->judul, 60) }}</h2>
                                <p class="text-sm text-[#252756]/70 mt-3 leading-relaxed">{{ \Illuminate\Support\Str::limit($item->ringkasan ?: strip_tags($item->konten), 100) }}</p>
                                
                                <div class="mt-5 pt-5 border-t border-black/5 flex items-center justify-between">
                                    <a href="{{ route('artikel.show', $item->slug) }}" class="inline-flex items-center gap-2 text-sm font-bold text-[#E55836] group-hover:text-[#FABA3B] transition">Baca selengkapnya <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i></a>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="md:col-span-2 lg:col-span-3 bg-white/50 backdrop-blur-md rounded-3xl border border-dashed border-black/20 p-12 text-center text-[#252756]/60 font-medium">Belum ada artikel atau berita.</div>
                    @endforelse
                </div>

                <div class="mt-12">
                    {{ $artikel->links() }}
                </div>
            </div>
        </div>
    </section>
</div>
@endsection


