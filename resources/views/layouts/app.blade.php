<!DOCTYPE html>
<html lang="id" x-data="{ darkMode: localStorage.getItem('darkMode') === null ? window.matchMedia('(prefers-color-scheme: dark)').matches : localStorage.getItem('darkMode') === 'true', sidebarOpen: window.innerWidth >= 1024, isMobile: window.innerWidth < 1024 }"
      x-init="$watch('darkMode', v => localStorage.setItem('darkMode', v))"
      @resize.window="if (isMobile && window.innerWidth >= 1024) sidebarOpen = true; isMobile = window.innerWidth < 1024"
      @keydown.escape.window="if (isMobile) sidebarOpen = false"
      :class="{ 'dark': darkMode }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') &mdash; {{ $setting->nama_bem ?? 'Website BEM' }}</title>
    <meta name="theme-color" content="#252756">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @livewireStyles
    @stack('styles')
</head>
<body class="bg-neutral-50 dark:bg-neutral-900 text-neutral-900 dark:text-neutral-100 font-sans antialiased">

<div class="flex h-screen overflow-hidden">
    <button x-show="isMobile && sidebarOpen" x-cloak type="button" @click="sidebarOpen = false" aria-label="Tutup navigasi" class="fixed inset-0 z-30 bg-neutral-950/45 backdrop-blur-[2px] lg:hidden"></button>

    <!-- Sidebar -->
    <aside id="dashboard-sidebar" x-show="sidebarOpen" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="-translate-x-full opacity-0" x-transition:enter-end="translate-x-0 opacity-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="translate-x-0 opacity-100" x-transition:leave-end="-translate-x-full opacity-0" class="fixed inset-y-0 left-0 z-40 w-64 bg-white dark:bg-gray-800 shadow-lg flex-shrink-0 flex flex-col border-r border-gray-200 dark:border-gray-700 transition-transform duration-300 lg:static lg:z-auto">
        <!-- Logo -->
        <div class="h-16 flex items-center px-6 border-b border-gray-200 dark:border-gray-700">
            <a href="{{ route('dashboard.index') }}" class="flex items-center gap-3">
                <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                </div>
                <span class="font-bold text-gray-900 dark:text-white text-lg">{{ $setting->nama_bem ?? 'Website BEM' }}</span>
            </a>
        </div>

        <!-- Navigation -->
        <nav @click="if (isMobile && $event.target.closest('a')) sidebarOpen = false" class="flex-1 px-4 py-4 overflow-y-auto space-y-1">
            <!-- Dashboard -->
            <a href="{{ route('dashboard.index') }}" class="sidebar-link {{ request()->routeIs('dashboard.index') ? 'active' : '' }}">
                <i class="fa-solid fa-house"></i>
                <span>Dashboard</span>
            </a>

            @hasrole('super_admin|admin')
            <!-- Admin Section -->
            <div class="pt-3 pb-1">
                <p class="px-3 text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider">Manajemen</p>
            </div>
            <a href="{{ route('dashboard.kementerian.index') }}" class="sidebar-link {{ request()->routeIs('dashboard.kementerian.*') ? 'active' : '' }}">
                <i class="fa-solid fa-building-columns"></i>
                <span>Kementerian</span>
            </a>
            <a href="{{ route('dashboard.departemen.index') }}" class="sidebar-link {{ request()->routeIs('dashboard.departemen.*') ? 'active' : '' }}">
                <i class="fa-solid fa-users"></i>
                <span>Departemen</span>
            </a>
            <a href="{{ route('dashboard.users.index') }}" class="sidebar-link {{ request()->routeIs('dashboard.users.*') ? 'active' : '' }}">
                <i class="fa-solid fa-users-gear"></i>
                <span>Pengguna</span>
            </a>
            <a href="{{ route('dashboard.aspirasi.index') }}" class="sidebar-link {{ request()->routeIs('dashboard.aspirasi.*') ? 'active' : '' }}">
                <i class="fa-solid fa-bullhorn"></i>
                <span>Aspirasi Publik</span>
                @php $pendingCount = \App\Models\Aspirasi::where('status','pending')->count(); @endphp
                @if($pendingCount > 0)
                    <span class="ml-auto bg-red-500 text-white text-xs rounded-full px-2 py-0.5">{{ $pendingCount }}</span>
                @endif
            </a>
            <a href="{{ route('dashboard.lpj.index') }}" class="sidebar-link {{ request()->routeIs('dashboard.lpj.*') ? 'active' : '' }}">
                <i class="fa-solid fa-file-invoice"></i>
                <span>LPJ</span>
            </a>

            <div class="pt-3 pb-1">
                <p class="px-3 text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider">Website BEM</p>
            </div>
            <a href="{{ route('dashboard.bem-settings.index') }}" class="sidebar-link {{ request()->routeIs('dashboard.bem-settings.*') ? 'active' : '' }}">
                <span>Pengaturan BEM</span>
            </a>
            <a href="{{ route('dashboard.nilai-utama.index') }}" class="sidebar-link {{ request()->routeIs('dashboard.nilai-utama.*') ? 'active' : '' }}">
                <span>Nilai Utama</span>
            </a>
            <a href="{{ route('dashboard.program-kerja.index') }}" class="sidebar-link {{ request()->routeIs('dashboard.program-kerja.*') ? 'active' : '' }}">
                <span>Program Kerja</span>
            </a>
            <a href="{{ route('dashboard.anggota.index') }}" class="sidebar-link {{ request()->routeIs('dashboard.anggota.*') ? 'active' : '' }}">
                <span>Anggota</span>
            </a>
            <a href="{{ route('dashboard.layanan.index') }}" class="sidebar-link {{ request()->routeIs('dashboard.layanan.*') ? 'active' : '' }}">
                <span>Layanan</span>
            </a>
            <a href="{{ route('dashboard.artikel-admin.index') }}" class="sidebar-link {{ request()->routeIs('dashboard.artikel-admin.*') ? 'active' : '' }}">
                <span>Artikel & Berita</span>
            </a>
            <a href="{{ route('dashboard.galeri.index') }}" class="sidebar-link {{ request()->routeIs('dashboard.galeri.*') ? 'active' : '' }}">
                <span>Galeri</span>
            </a>
            <a href="{{ route('dashboard.instagram-posts.index') }}" class="sidebar-link {{ request()->routeIs('dashboard.instagram-posts.*') ? 'active' : '' }}">
                <span>Instagram Posts</span>
            </a>
            <a href="{{ route('dashboard.kalender.index') }}" class="sidebar-link {{ request()->routeIs('dashboard.kalender.*') ? 'active' : '' }}">
                <span>Kalender Kegiatan</span>
            </a>
            @endhasrole

            @hasrole('kementerian|departemen')
            <div class="pt-3 pb-1">
                <p class="px-3 text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider">Proyek</p>
            </div>
            <a href="{{ route('dashboard.projects.index') }}" class="sidebar-link {{ request()->routeIs('dashboard.projects.*') && !request()->routeIs('dashboard.projects.show') ? 'active' : '' }}">
                <i class="fa-solid fa-briefcase"></i>
                <span>Proyek</span>
            </a>
            <a href="{{ route('dashboard.lpj.index') }}" class="sidebar-link {{ request()->routeIs('dashboard.lpj.*') ? 'active' : '' }}">
                <i class="fa-solid fa-file-invoice"></i>
                <span>LPJ</span>
            </a>
            @endhasrole

            @hasrole('kementerian')
            <a href="{{ route('dashboard.departemen.index') }}" class="sidebar-link {{ request()->routeIs('dashboard.departemen.*') ? 'active' : '' }}">
                <i class="fa-solid fa-users"></i>
                <span>Departemen Saya</span>
            </a>
            @endhasrole
        </nav>

        <!-- User info at bottom -->
        <div class="border-t border-gray-200 dark:border-gray-700 p-4">
            <div class="flex items-center gap-3" x-data="{ open: false }">
                <img src="{{ auth()->user()->avatar_url }}" alt="" aria-hidden="true" class="w-9 h-9 rounded-full object-cover">
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-900 dark:text-white truncate">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400 capitalize">{{ auth()->user()->getRoleNames()->first() ?? '' }}</p>
                </div>
                <div class="relative">
                    <button type="button" @click="open = !open" aria-label="Menu akun" :aria-expanded="open.toString()" class="w-11 h-11 inline-flex items-center justify-center rounded-xl text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                        <i class="fa-solid fa-ellipsis-vertical"></i>
                    </button>
                    <div x-show="open" @click.away="open = false" class="absolute bottom-8 right-0 w-48 bg-white dark:bg-gray-700 rounded-lg shadow-lg border border-gray-200 dark:border-gray-600 py-1 z-50">
                        <a href="{{ route('portal.index') }}" target="_blank" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-600">
                            <i class="fa-solid fa-arrow-up-right-from-square"></i>
                            Portal Publik
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full flex items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20">
                                <i class="fa-solid fa-right-from-bracket"></i>
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main content -->
    <div class="flex-1 flex flex-col overflow-hidden">
        <!-- Top bar -->
        <header class="h-16 bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 flex items-center px-4 md:px-6 gap-3 md:gap-4">
            <button type="button" @click="sidebarOpen = !sidebarOpen" :aria-expanded="sidebarOpen.toString()" aria-controls="dashboard-sidebar" aria-label="Buka atau tutup navigasi" class="w-11 h-11 inline-flex items-center justify-center rounded-xl text-gray-500 hover:text-gray-700 dark:hover:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                <i class="fa-solid fa-bars"></i>
            </button>

            <div class="flex-1">
                <h1 class="truncate text-lg font-semibold text-gray-900 dark:text-white">@yield('page-title', 'Dashboard')</h1>
            </div>

            <div class="flex items-center gap-3">
                <!-- Dark mode toggle -->
                <button type="button" @click="darkMode = !darkMode" :aria-label="darkMode ? 'Aktifkan tema terang' : 'Aktifkan tema gelap'" class="w-11 h-11 inline-flex items-center justify-center text-gray-500 hover:text-gray-700 dark:hover:text-gray-300 rounded-xl hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                    <i class="fa-solid fa-moon" x-show="!darkMode" x-cloak></i>
                    <i class="fa-solid fa-sun" x-show="darkMode" x-cloak></i>
                </button>

                <!-- Notifications -->
                <div class="relative" x-data="{ notifOpen: false }">
                    <button type="button" @click="notifOpen = !notifOpen" :aria-expanded="notifOpen.toString()" aria-label="Notifikasi" class="relative w-11 h-11 inline-flex items-center justify-center text-gray-500 hover:text-gray-700 dark:hover:text-gray-300 rounded-xl hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                        <i class="fa-solid fa-bell"></i>
                        @php $unread = auth()->user()->unreadNotifications->count(); @endphp
                        @if($unread > 0)
                            <span class="absolute top-1 right-1 w-4 h-4 bg-red-500 text-white text-xs rounded-full flex items-center justify-center">{{ $unread }}</span>
                        @endif
                    </button>
                    <div x-show="notifOpen" @click.away="notifOpen = false" class="absolute right-0 top-12 w-80 bg-white dark:bg-gray-800 rounded-xl shadow-xl border border-gray-200 dark:border-gray-700 z-50 overflow-hidden">
                        <div class="px-4 py-3 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center">
                            <h3 class="font-semibold text-gray-900 dark:text-white">Notifikasi</h3>
                        </div>
                        <div class="max-h-72 overflow-y-auto">
                            @forelse(auth()->user()->notifications->take(5) as $notif)
                                <div class="px-4 py-3 hover:bg-gray-50 dark:hover:bg-gray-700 border-b border-gray-100 dark:border-gray-700 last:border-0 {{ $notif->read_at ? 'opacity-60' : '' }}">
                                    <p class="text-sm text-gray-800 dark:text-gray-200">{{ $notif->data['message'] ?? '-' }}</p>
                                    <p class="text-xs text-gray-400 mt-1">{{ $notif->created_at->diffForHumans() }}</p>
                                </div>
                            @empty
                                <div class="px-4 py-6 text-center text-sm text-gray-400">Tidak ada notifikasi</div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <img src="{{ auth()->user()->avatar_url }}" alt="" aria-hidden="true" class="w-9 h-9 rounded-full object-cover border-2 border-indigo-200">
            </div>
        </header>

        <!-- Page content -->
        <main class="flex-1 overflow-y-auto p-4 md:p-6">
            @if(session('success'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                     class="mb-4 px-4 py-3 bg-green-50 border border-green-200 text-green-700 rounded-lg flex items-center gap-2">
                    <i class="fa-solid fa-circle-check"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 px-4 py-3 bg-red-50 border border-red-200 text-red-700 rounded-lg">
                    <ul class="list-disc list-inside text-sm space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

@livewireScripts
@stack('scripts')
</body>
</html>
