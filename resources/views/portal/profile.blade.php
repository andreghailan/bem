@extends('layouts.public-bem')
@section('title', 'Profil Saya - LENTERA')

@section('content')
<!-- Dark Hero Section -->
<section class="relative pt-32 pb-24 bg-[#252756] overflow-hidden">
    <div class="absolute inset-0 opacity-[0.05]" style="background-image: url('{{ asset('images/pattern-bg.jpg') }}'); background-repeat: repeat; background-size: 350px;"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-[#252756] to-transparent"></div>
    <div class="max-w-5xl mx-auto px-4 lg:px-6 relative z-10">
        <h1 class="text-3xl md:text-4xl lg:text-5xl font-black text-white leading-tight">
            Profil <span class="text-[#FABA3B]">Saya</span>
        </h1>
        <p class="text-white/60 mt-2 font-medium">Kelola informasi akun dan pantau status laporan aspirasi kamu.</p>
    </div>
</section>

<!-- Content Section -->
<section class="bg-[#f8fafc] pb-24 relative">
    <div class="max-w-5xl mx-auto px-4 lg:px-6 relative z-10 -mt-12">
        @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 rounded-xl px-5 py-4 mb-6 flex items-center gap-3 text-sm text-emerald-700 font-medium shadow-sm">
            <i class="fa-solid fa-circle-check text-emerald-500 text-lg"></i> {{ session('success') }}
        </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Edit Profile Sidebar -->
            <div class="lg:col-span-4 bg-white rounded-3xl shadow-xl shadow-black/5 border border-black/5 p-6 md:p-8">
                <h2 class="font-bold text-[#252756] mb-6 flex items-center gap-2 border-b border-black/5 pb-4"><i class="fa-solid fa-user-pen text-[#FABA3B]"></i> Edit Profil</h2>
                <form method="POST" action="{{ route('portal.profile.update') }}" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    
                    <div class="text-center mb-6 relative group inline-block w-full">
                        <div class="w-24 h-24 rounded-full mx-auto border-4 border-[#FABA3B]/20 p-1 relative overflow-hidden group-hover:border-[#FABA3B] transition-colors duration-300">
                            <img src="{{ auth()->user()->avatar_url }}" class="w-full h-full rounded-full object-cover shadow-inner" id="avatar-preview">
                            <label for="avatar" class="absolute inset-0 bg-black/50 text-white flex flex-col items-center justify-center opacity-0 group-hover:opacity-100 cursor-pointer transition-opacity duration-300 rounded-full text-xs font-bold">
                                <i class="fa-solid fa-camera mb-1"></i> Ganti
                            </label>
                        </div>
                        <input type="file" id="avatar" name="avatar" accept="image/*" class="hidden" onchange="document.getElementById('avatar-preview').src = URL.createObjectURL(this.files[0])">
                    </div>
                    
                    <div class="space-y-5">
                        <div>
                            <label class="block text-[11px] font-bold text-[#252756]/60 uppercase tracking-wider mb-1.5">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required class="w-full border border-black/10 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-[#FABA3B] focus:ring-1 focus:ring-[#FABA3B] bg-[#f8fafc] transition-all text-[#252756] font-medium @error('name') border-red-400 @enderror">
                            @error('name')<p class="text-xs text-red-500 mt-1.5 font-medium">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-[#252756]/60 uppercase tracking-wider mb-1.5">Email Akses</label>
                            <input type="text" value="{{ auth()->user()->email }}" disabled class="w-full border border-black/5 bg-slate-100 rounded-xl px-4 py-3 text-sm text-[#252756]/50 font-medium cursor-not-allowed">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-[#252756]/60 uppercase tracking-wider mb-1.5">Password Baru <span class="text-[#252756]/30 normal-case tracking-normal text-[10px]">(Opsional)</span></label>
                            <input type="password" name="password" placeholder="Kosongkan jika tidak diubah" class="w-full border border-black/10 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-[#FABA3B] focus:ring-1 focus:ring-[#FABA3B] bg-[#f8fafc] transition-all text-[#252756] @error('password') border-red-400 @enderror">
                            @error('password')<p class="text-xs text-red-500 mt-1.5 font-medium">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-[#252756]/60 uppercase tracking-wider mb-1.5">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" placeholder="Ulangi password baru" class="w-full border border-black/10 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-[#FABA3B] focus:ring-1 focus:ring-[#FABA3B] bg-[#f8fafc] transition-all text-[#252756]">
                        </div>
                        <button type="submit" class="w-full bg-[#252756] hover:bg-[#1a1c3f] text-white text-sm font-bold py-3.5 rounded-xl transition-colors shadow-lg shadow-[#252756]/20 flex items-center justify-center gap-2 mt-2 cursor-pointer">
                            <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>

            <!-- My Aspirasi -->
            <div class="lg:col-span-8">
                <div class="bg-white rounded-3xl shadow-xl shadow-black/5 border border-black/5 p-6 md:p-8">
                    <div class="flex items-center justify-between border-b border-black/5 pb-4 mb-6">
                        <h2 class="font-bold text-[#252756] flex items-center gap-2"><i class="fa-solid fa-list-check text-[#E55836]"></i> Laporan Saya <span class="bg-slate-100 text-[#252756] text-xs px-2 py-0.5 rounded-full ml-1">{{ $myAspirasi->total() }}</span></h2>
                        <a href="{{ route('portal.create') }}" class="text-xs font-bold bg-[#FABA3B] text-[#252756] px-4 py-2 rounded-lg hover:bg-[#ffe08a] transition shadow-md shadow-[#FABA3B]/20"><i class="fa-solid fa-plus mr-1"></i> Lapor Baru</a>
                    </div>
                    
                    <div class="space-y-4">
                        @forelse($myAspirasi as $asp)
                        <div class="bg-[#f8fafc] rounded-2xl border border-black/5 hover:border-[#FABA3B]/40 hover:shadow-md transition-all p-4 group">
                            <div class="flex flex-col sm:flex-row gap-4 items-start">
                                @if($asp->media->first())
                                    <div class="w-full sm:w-24 h-32 sm:h-24 shrink-0 rounded-xl overflow-hidden bg-slate-200">
                                        <img src="{{ asset('storage/'.$asp->media->first()->file_path) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                    </div>
                                @endif
                                <div class="flex-1 min-w-0 w-full">
                                    <div class="flex items-center justify-between gap-2 mb-2 flex-wrap">
                                        <span class="text-[10px] font-black uppercase tracking-widest px-2.5 py-1 rounded-md {{ str_contains($asp->status_color, 'yellow') ? 'bg-[#FABA3B]/20 text-amber-700' : (str_contains($asp->status_color, 'blue') ? 'bg-blue-100 text-blue-700' : 'bg-emerald-100 text-emerald-700') }}">
                                            {{ $asp->status_label }}
                                        </span>
                                        <span class="text-[10px] font-bold text-[#252756]/40 uppercase tracking-wider"><i class="fa-regular fa-clock mr-1"></i> {{ $asp->created_at->diffForHumans() }}</span>
                                    </div>
                                    <a href="{{ route('portal.show', $asp) }}" class="font-black text-[#252756] text-lg hover:text-[#E55836] transition-colors line-clamp-2 leading-tight mb-2">{{ $asp->title }}</a>
                                    <div class="flex items-center gap-4 text-xs font-bold text-[#252756]/50">
                                        <span class="flex items-center gap-1.5"><i class="fa-solid fa-thumbs-up text-[#252756]/30"></i> {{ $asp->likes_count }} Dukungan</span>
                                        <span class="flex items-center gap-1.5"><i class="fa-solid fa-comment text-[#252756]/30"></i> {{ $asp->replies_count }} Balasan</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="bg-slate-50 rounded-2xl p-10 text-center border border-dashed border-black/10">
                            <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-sm border border-black/5">
                                <i class="fa-regular fa-folder-open text-2xl text-[#252756]/30"></i>
                            </div>
                            <h3 class="text-[#252756] font-bold mb-1">Belum Ada Laporan</h3>
                            <p class="text-sm text-[#252756]/50 mb-5">Kamu belum pernah membuat laporan atau aspirasi apapun.</p>
                            <a href="{{ route('portal.create') }}" class="inline-flex items-center gap-2 bg-[#252756] text-white text-sm font-bold px-6 py-3 rounded-xl hover:bg-[#1a1c3f] transition-colors shadow-lg shadow-[#252756]/20">Mulai Laporan Pertamamu <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                        @endforelse
                    </div>
                    <div class="mt-6">{{ $myAspirasi->links() }}</div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection


