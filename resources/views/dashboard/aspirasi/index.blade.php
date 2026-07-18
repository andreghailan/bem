@extends('layouts.app')
@section('title', 'Aspirasi Publik')
@section('page-title', 'Kelola Aspirasi Publik')

@section('content')
<!-- Stats -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    @foreach([['label'=>'Total','val'=>$stats['total'],'c'=>'text-gray-900'],['label'=>'Pending','val'=>$stats['pending'],'c'=>'text-yellow-600'],['label'=>'Proses','val'=>$stats['in_progress'],'c'=>'text-blue-600'],['label'=>'Selesai','val'=>$stats['resolved'],'c'=>'text-green-600']] as $s)
    <div class="bg-white dark:bg-gray-800 rounded-2xl p-4 shadow-sm border border-gray-100 dark:border-gray-700 text-center">
        <p class="text-2xl font-bold {{ $s['c'] }} dark:{{ $s['c'] }}">{{ $s['val'] }}</p>
        <p class="text-xs text-gray-400 mt-1">{{ $s['label'] }}</p>
    </div>
    @endforeach
</div>

<!-- Filters -->
<div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-4 mb-4">
    <form method="GET" class="flex flex-wrap gap-3 items-end">
        <div>
            <label class="form-label text-xs">Status</label>
            <select name="status" class="form-input py-2 text-sm">
                <option value="">Semua</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>Proses</option>
                <option value="resolved" {{ request('status') === 'resolved' ? 'selected' : '' }}>Selesai</option>
                <option value="irrelevant" {{ request('status') === 'irrelevant' ? 'selected' : '' }}>Tidak Relevan</option>
            </select>
        </div>
        <div>
            <label class="form-label text-xs">Tag</label>
            <select name="tag" class="form-input py-2 text-sm">
                <option value="">Semua Tag</option>
                @foreach($tags as $tag)
                    <option value="{{ $tag->tag_name }}" {{ request('tag') === $tag->tag_name ? 'selected' : '' }}>#{{ $tag->tag_name }} ({{ $tag->count }})</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label text-xs">Dari Tanggal</label>
            <input type="date" name="from" value="{{ request('from') }}" class="form-input py-2 text-sm">
        </div>
        <div>
            <label class="form-label text-xs">Sampai</label>
            <input type="date" name="to" value="{{ request('to') }}" class="form-input py-2 text-sm">
        </div>
        <label class="flex items-center gap-1.5 text-sm text-gray-600">
            <input type="checkbox" name="no_reply" value="1" {{ request('no_reply') ? 'checked' : '' }} class="rounded border-gray-300">
            Belum dibalas
        </label>
        <button type="submit" class="btn-primary py-2 text-sm">Filter</button>
        <a href="{{ route('dashboard.aspirasi.index') }}" class="btn-secondary py-2 text-sm">Reset</a>
        <a href="{{ route('dashboard.aspirasi.export') . '?' . http_build_query(request()->all()) }}" class="ml-auto text-sm text-emerald-600 hover:text-emerald-700 flex items-center gap-1.5 border border-emerald-200 rounded-xl px-3 py-2 hover:bg-emerald-50 transition-colors">
            <i class="fa-solid fa-upload"></i>
            Export CSV
        </a>
    </form>
</div>

<!-- List -->
<div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
    <div class="divide-y divide-gray-100 dark:divide-gray-700">
        @forelse($aspirasi as $asp)
        <div class="p-5 hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
            <div class="flex items-start gap-4">
                <!-- Thumbnail -->
                @if($asp->media->first())
                    <img src="{{ asset('storage/'.$asp->media->first()->file_path) }}" class="w-16 h-16 rounded-xl object-cover shrink-0" alt="">
                @endif
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 mb-1.5">
                        <span class="text-xs px-2 py-0.5 rounded-full {{ $asp->status_color }}">{{ $asp->status_label }}</span>
                        @if($asp->replies_count === 0)
                            <span class="text-xs bg-red-50 text-red-600 px-2 py-0.5 rounded-full">Belum dibalas</span>
                        @endif
                        <span class="text-xs text-gray-400 ml-auto">{{ $asp->created_at->diffForHumans() }}</span>
                    </div>
                    <a href="{{ route('dashboard.aspirasi.show', $asp) }}" class="font-semibold text-gray-900 dark:text-white hover:text-indigo-600 transition-colors">{{ $asp->title }}</a>
                    <p class="text-sm text-gray-500 mt-1 line-clamp-1">{{ strip_tags($asp->body) }}</p>
                    <div class="flex flex-wrap gap-1.5 mt-2">
                        @foreach($asp->tags as $tag)
                            <span class="text-xs bg-amber-50 text-amber-700 px-2 py-0.5 rounded-full">#{{ $tag->tag_name }}</span>
                        @endforeach
                        <span class="text-xs text-gray-400 ml-auto">{{ $asp->display_name }} Â· {{ $asp->likes_count }} ðŸ‘ Â· {{ $asp->replies_count }} ðŸ’¬</span>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="py-14 text-center text-gray-400 text-sm">Tidak ada aspirasi yang sesuai filter</div>
        @endforelse
    </div>
</div>
<div class="mt-4">{{ $aspirasi->withQueryString()->links() }}</div>
@endsection
