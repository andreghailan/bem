<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Aspirasi Warga') &mdash; {{ $setting->nama_bem ?? 'Website BEM' }}</title>
    <meta name="theme-color" content="#252756">
    <meta name="description" content="@yield('meta_description', \Illuminate\Support\Str::limit(strip_tags($setting->visi ?? 'Website resmi Badan Eksekutif Mahasiswa.'), 152))">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="{{ $setting->nama_bem ?? 'Website BEM' }}">
    <meta property="og:title" content="@yield('title', 'Aspirasi Warga') &mdash; {{ $setting->nama_bem ?? 'Website BEM' }}">
    <meta property="og:description" content="@yield('meta_description', \Illuminate\Support\Str::limit(strip_tags($setting->visi ?? 'Website resmi Badan Eksekutif Mahasiswa.'), 152))">
    <meta property="og:url" content="{{ request()->url() }}">
    <meta property="og:image" content="{{ $setting?->logo ? asset('storage/' . $setting->logo) : asset('favicon.ico') }}">
    <meta property="og:image:alt" content="Logo {{ $setting->nama_bem ?? 'Badan Eksekutif Mahasiswa' }}">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="@yield('title', 'Aspirasi Warga') &mdash; {{ $setting->nama_bem ?? 'Website BEM' }}">
    <meta name="twitter:description" content="@yield('meta_description', \Illuminate\Support\Str::limit(strip_tags($setting->visi ?? 'Website resmi Badan Eksekutif Mahasiswa.'), 152))">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    @stack('meta')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @livewireStyles
    @stack('styles')
</head>
<body class="bg-[#f7f2eb] font-sans antialiased text-slate-800">

<!-- Navbar -->
<nav class="bg-white/95 backdrop-blur border-b border-[#e2d3c2] sticky top-0 z-40 shadow-sm">
    <div class="w-full px-4 sm:px-6 lg:px-8 h-14 flex items-center justify-between">
        <a href="{{ route('portal.index') }}" class="flex items-center gap-2 font-bold text-[#5b3b25] text-xl">
            <div class="w-8 h-8 bg-[#8a5a3a] rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                </svg>
            </div>
            <span>LENTERA</span>
        </a>

        <div class="flex items-center gap-3">
            <a href="{{ route('portal.create') }}" class="hidden sm:inline-flex items-center gap-1.5 bg-[#8a5a3a] hover:bg-[#70452a] text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                <i class="fa-solid fa-plus"></i>
                Buat Laporan
            </a>

            @auth
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center gap-2 text-sm text-gray-700 hover:text-[#8a5a3a]">
                        <img src="{{ auth()->user()->avatar_url }}" class="w-8 h-8 rounded-full object-cover border-2 border-[#e3cbb5]" alt="">
                        <span class="hidden sm:block font-medium">{{ auth()->user()->name }}</span>
                    </button>
                    <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-gray-100 py-1 z-50">
                        <a href="{{ route('portal.profile') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-[#f7eee4]">
                            <i class="fa-solid fa-user"></i>
                            Profil Saya
                        </a>
                        @if(auth()->user()->hasAnyRole(['super_admin', 'admin', 'kementerian', 'departemen']))
                            <a href="{{ route('dashboard.index') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-[#f7eee4]">
                                <i class="fa-solid fa-house"></i>
                                Dashboard
                            </a>
                        @endif
                        <hr class="my-1">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full flex items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                <i class="fa-solid fa-right-from-bracket"></i>
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="text-sm text-gray-600 hover:text-[#8a5a3a] font-medium">Masuk</a>
                <a href="{{ route('register') }}" class="text-sm bg-[#f6eadf] hover:bg-[#ecd9c6] text-[#7a4b2d] px-3 py-1.5 rounded-lg font-medium transition-colors">Daftar</a>
            @endauth
        </div>
    </div>
</nav>

<!-- Main content -->
<main class="{{ request()->routeIs('portal.*') ? 'w-full px-3 sm:px-6 lg:px-8 py-6' : 'max-w-5xl mx-auto px-4 sm:px-6 py-6' }}">
    @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
             class="mb-4 px-4 py-3 bg-green-50 border border-green-200 text-green-700 rounded-lg flex items-center gap-2 text-sm">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') }}
        </div>
    @endif
    @if(session('info'))
        <div class="mb-4 px-4 py-3 bg-blue-50 border border-blue-200 text-blue-700 rounded-lg text-sm">
            {{ session('info') }}
        </div>
    @endif
    @if($errors->any())
        <div class="mb-4 px-4 py-3 bg-red-50 border border-red-200 text-red-700 rounded-lg">
            <ul class="list-disc list-inside text-sm space-y-1">
                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

<footer id="kontak" class="mt-10 rounded-t-[1.6rem] overflow-hidden border-t border-[#d7c2ac] bg-[#f8f2ea]">
    <div class="w-full px-4 sm:px-6 lg:px-8 py-8 md:py-10 grid lg:grid-cols-12 gap-7 items-start relative">
        <div class="lg:col-span-3 flex items-start gap-3">
            <img src="{{ $setting?->logo ? asset('storage/' . $setting->logo) : 'https://placehold.co/140x140/png' }}" alt="Logo BEM" class="w-20 h-20 object-contain">
            <div>
                <h3 class="font-display text-2xl text-[#4f3421] leading-none">{{ $setting->nama_bem ?? 'BEM Kabinet NawaSena' }}</h3>
                <p class="text-xs text-[#8b7462] mt-1">Periode {{ $setting->periode ?? '2026/2027' }}</p>
            </div>
        </div>

        <div class="lg:col-span-4">
            <h4 class="font-bold text-[#5f4129]">{{ $setting->universitas ?? 'STT NURUL FIKRI' }}</h4>
            <p class="mt-3 text-sm text-[#7b6553] leading-relaxed">
                Jalan Lenteng Agung Raya No.20 RT.5/RW.1, Srengseng Sawah, Kec. Jagakarsa, Kota Jakarta Selatan, 12640.
            </p>
        </div>

        <div class="lg:col-span-2">
            <h4 class="font-bold text-[#5f4129]">Akses Cepat</h4>
            <ul class="mt-3 space-y-1.5 text-sm text-[#6f5a49]">
                <li><a href="{{ route('beranda') }}#beranda" class="hover:text-[#5a3a22]">Beranda</a></li>
                <li><a href="{{ route('beranda') }}#berita" class="hover:text-[#5a3a22]">Berita</a></li>
                <li><a href="{{ route('beranda') }}#artikel" class="hover:text-[#5a3a22]">Artikel</a></li>
                <li><a href="{{ route('beranda') }}#program-kerja" class="hover:text-[#5a3a22]">Program Kerja</a></li>
            </ul>
        </div>

        <div class="lg:col-span-3">
            <h4 class="font-bold text-[#5f4129]">Sosial</h4>
            <ul class="mt-3 space-y-2 text-sm text-[#6f5a49]">
                <li>Instagram: @{{ $setting->instagram_username ?? 'bemnawasena' }}</li>
                <li>Email: bem@nurulfikri.ac.id</li>
            </ul>
            <a href="#" onclick="window.scrollTo({top: 0, behavior: 'smooth'}); return false;" class="mt-5 inline-flex w-8 h-8 rounded-full border border-[#bfa389] text-[#61452f] items-center justify-center bg-white" title="Kembali ke atas">â†‘</a>
        </div>
    </div>

    <div class="bg-[#3f2818] border-t border-[#7b5a42]/40">
        <div class="w-full px-4 sm:px-6 lg:px-8 py-3">
            <p class="text-[11px] text-[#f1ddca]">Copyright All Rights Reserved Â© {{ date('Y') }} - Departemen Media Informasi {{ $setting->nama_bem ?? 'BEM Kabinet NawaSena' }}</p>
        </div>
    </div>
</footer>

<!-- Mobile FAB -->
<a href="{{ route('portal.create') }}" class="sm:hidden fixed bottom-6 right-6 bg-[#8a5a3a] text-white w-14 h-14 rounded-full shadow-lg flex items-center justify-center z-50 hover:bg-[#70452a] transition-colors">
    <i class="fa-solid fa-plus"></i>
</a>

@livewireScripts
@stack('scripts')
</body>
</html>
