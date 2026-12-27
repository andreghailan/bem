@extends('layouts.app')
@section('title', 'Instagram Posts')
@section('page-title', 'Instagram Posts')

@section('content')
<div>
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Instagram</h1>
            <p class="text-gray-600 mt-1">List beberapa feed terbaru dari instagram BEM Kabinet NawaSena</p>
        </div>
        <a href="{{ route('dashboard.instagram-posts.create') }}" class="px-6 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg transition">+ Tambah Post</a>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Thumbnail</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Caption</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Author</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Urutan</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($items as $item)
                <tr class="hover:bg-gray-50 transition">
                    <!-- Thumbnail -->
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="w-16 h-20 rounded-md bg-gray-100 flex items-center justify-center overflow-hidden">
                            <img src="{{ $item->display_thumbnail_url }}" alt="{{ $item->caption }}" class="max-w-full max-h-full w-auto h-auto object-contain rounded-md">
                        </div>
                    </td>
                    
                    <!-- Caption -->
                    <td class="px-6 py-4">
                        <p class="text-sm font-medium text-gray-900 line-clamp-2 max-w-xs">{{ $item->caption }}</p>
                        @if($item->description)
                        <p class="text-xs text-gray-500 line-clamp-1 mt-1">{{ $item->description }}</p>
                        @endif
                    </td>
                    
                    <!-- Author -->
                    <td class="px-6 py-4 whitespace-nowrap">
                        <p class="text-sm font-medium text-gray-900">{{ $item->author_name ?? 'bemnawasena' }}</p>
                    </td>
                    
                    <!-- Urutan -->
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-3 py-1 text-xs font-semibold rounded-full {{ $item->urutan === 1 ? 'bg-yellow-100 text-yellow-800' : ($item->urutan === 2 ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800') }}">
                            {{ $item->urutan === 1 ? 'Featured' : ($item->urutan === 2 ? 'Popular' : 'Recent') }}
                        </span>
                    </td>
                    
                    <!-- Actions -->
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <div class="flex gap-2">
                            <a href="{{ route('dashboard.instagram-posts.edit', $item) }}" class="px-3 py-1 bg-indigo-100 hover:bg-indigo-200 text-indigo-700 rounded-md transition text-xs font-semibold">Edit</a>
                            <form method="POST" action="{{ route('dashboard.instagram-posts.destroy', $item) }}" onsubmit="return confirm('Hapus post ini?')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1 bg-red-100 hover:bg-red-200 text-red-700 rounded-md transition text-xs font-semibold">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center">
                        <p class="text-gray-500 text-lg mb-3">Belum ada Instagram posts</p>
                        <a href="{{ route('dashboard.instagram-posts.create') }}" class="text-indigo-600 hover:underline font-semibold">Tambah post pertama</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $items->links() }}
    </div>
</div>
@endsection
