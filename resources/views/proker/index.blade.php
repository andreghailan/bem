@extends('layouts.public-bem')

@section('title', 'Semua Program Kerja')

@section('content')
<div class="bg-[#f8fafc] pt-28 pb-16 relative">
    <section class="max-w-7xl mx-auto px-4 md:px-6 relative">
        <div class="rounded-[2.5rem] border border-black/5 shadow-2xl bg-white p-6 sm:p-8 md:p-12 relative overflow-hidden z-10">
            <div class="absolute inset-0 opacity-[0.12] z-0" style="background-image: url('{{ asset('images/pattern-bg.jpg') }}'); background-repeat: repeat; background-size: 350px;"></div>

            <div class="relative z-10">
                <a href="{{ route('beranda') }}#program-kerja" class="inline-flex items-center gap-2 text-sm font-bold text-[#E55836] hover:text-[#FABA3B] transition mb-5">
                    <i class="fa-solid fa-arrow-left text-xs" aria-hidden="true"></i> Kembali ke beranda
                </a>
                <p class="inline-block px-4 py-2 rounded-full bg-[#FABA3B]/20 text-[#252756] text-xs font-bold uppercase tracking-widest mb-3">
                    <i class="fa-solid fa-bolt mr-1" aria-hidden="true"></i> Gerak Strategis
                </p>
                <h1 class="font-display text-4xl md:text-5xl text-[#252756] font-black leading-tight">Semua Program Kerja</h1>
                <p class="mt-3 text-[#252756]/70">Jelajahi program kerja unggulan BEM berdasarkan departemen.</p>

                <form method="GET" action="{{ route('proker.index') }}" class="mt-7 grid gap-3 md:grid-cols-[1fr_1fr_auto]">
                    <label class="sr-only" for="proker-search">Cari program kerja</label>
                    <input id="proker-search" type="search" name="q" value="{{ $search }}" placeholder="Cari nama atau deskripsi program..." class="min-h-12 rounded-xl border border-black/10 bg-white/90 px-4 py-3 text-sm text-[#252756] placeholder:text-[#252756]/45 focus:outline-none focus:border-[#FABA3B] focus:ring-4 focus:ring-[#FABA3B]/20">
                    <label class="sr-only" for="proker-department">Pilih departemen</label>
                    <select id="proker-department" name="departemen" class="min-h-12 rounded-xl border border-black/10 bg-white/90 px-4 py-3 text-sm text-[#252756] focus:outline-none focus:border-[#FABA3B] focus:ring-4 focus:ring-[#FABA3B]/20">
                        <option value="">Semua departemen</option>
                        @foreach($departemenProker as $department)
                            <option value="{{ $department }}" @selected($selectedDepartment === $department)>{{ $department }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="inline-flex min-h-12 items-center justify-center gap-2 rounded-xl bg-[#FABA3B] px-6 py-3 text-sm font-bold text-[#252756] shadow-lg shadow-[#FABA3B]/25 transition hover:bg-[#ffe08a]">
                        <i class="fa-solid fa-magnifying-glass text-xs" aria-hidden="true"></i> Cari
                    </button>
                </form>

                <p class="mt-4 text-sm text-[#252756]/60">
                    Menampilkan {{ $programKerja->firstItem() ?? 0 }}–{{ $programKerja->lastItem() ?? 0 }} dari {{ $programKerja->total() }} program
                </p>

                <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @forelse($programKerja as $proker)
                        <article class="group relative h-[340px] overflow-hidden rounded-3xl border-2 border-[#252756]/10 bg-[#252756] shadow-lg transition duration-300 hover:-translate-y-1 hover:border-[#FABA3B]/70 hover:shadow-xl">
                            @if($proker->gambar)
                                <img src="{{ asset('storage/' . $proker->gambar) }}" alt="{{ $proker->judul }}" loading="lazy" decoding="async" class="absolute inset-0 h-full w-full object-cover transition duration-500 group-hover:scale-105">
                            @else
                                <div class="absolute inset-0 bg-gradient-to-br from-[#252756] via-[#34386f] to-[#E55836]/80" aria-hidden="true"></div>
                                <div class="absolute right-5 top-5 grid h-12 w-12 place-items-center rounded-2xl border border-white/20 bg-white/10 text-[#ffe08a]" aria-hidden="true"><i class="fa-solid fa-bolt"></i></div>
                            @endif
                            <div class="absolute inset-0 bg-[#252756]/55 transition duration-300 group-hover:bg-[#252756]/70"></div>
                            <div class="absolute inset-x-0 bottom-0 z-10 bg-gradient-to-t from-[#252756]/95 via-[#252756]/85 to-transparent p-5">
                                <span class="mb-2 inline-flex max-w-full items-center gap-2 truncate rounded-full bg-[#E55836] px-3 py-1.5 text-[10px] font-black uppercase tracking-wide text-white">
                                    <span class="h-2 w-2 shrink-0 rounded-full bg-white"></span>{{ $proker->departemen ?? '-' }}
                                </span>
                                <h2 class="line-clamp-2 min-h-[3.5rem] text-lg font-black leading-tight text-white transition group-hover:text-[#ffe08a]">{{ $proker->judul }}</h2>
                                <p class="mt-1.5 line-clamp-2 text-xs font-medium leading-relaxed text-white/90">{{ \Illuminate\Support\Str::limit(strip_tags($proker->deskripsi_singkat ?: $proker->konten), 100) }}</p>
                                <div class="mt-3 flex items-center justify-between gap-3 border-t border-white/15 pt-3">
                                    <span class="text-[11px] font-semibold uppercase tracking-wide text-[#ffe08a]">{{ $proker->status }}</span>
                                    <a href="{{ route('proker.show', $proker->slug) }}" class="inline-flex min-h-10 items-center rounded-lg bg-white/20 px-4 py-2 text-xs font-bold text-white transition hover:bg-white/30">Detail</a>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="sm:col-span-2 lg:col-span-3 rounded-2xl border border-dashed border-[#252756]/20 bg-white/70 p-10 text-center text-[#252756]/65">
                            Tidak ada program kerja yang sesuai. Coba ubah kata pencarian atau departemen.
                        </div>
                    @endforelse
                </div>

                @if($programKerja->hasPages())
                    <nav class="mt-8" aria-label="Halaman program kerja">
                        {{ $programKerja->links() }}
                    </nav>
                @endif
            </div>
        </div>
    </section>
</div>
@endsection
