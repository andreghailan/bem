@extends('layouts.app')
@section('title', 'Artikel & Berita')
@section('page-title', 'Artikel & Berita')

@section('content')
<div class="card">
    <div class="flex justify-between items-center mb-4"><h2 class="text-lg font-semibold">Daftar Artikel</h2><a href="{{ route('dashboard.artikel-admin.create') }}" class="btn-primary">Tambah</a></div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead><tr class="border-b"><th class="py-2 text-left">Judul</th><th class="py-2 text-left">Kategori</th><th class="py-2 text-left">Terbit</th><th class="py-2 text-left">Tanggal</th><th class="py-2 text-right">Aksi</th></tr></thead>
            <tbody>
            @forelse($items as $item)
                <tr class="border-b">
                    <td class="py-2">{{ $item->judul }}</td>
                    <td class="py-2 uppercase">{{ $item->kategori }}</td>
                    <td class="py-2">{{ $item->is_published ? 'Ya' : 'Tidak' }}</td>
                    <td class="py-2">{{ optional($item->published_at)->format('d-m-Y H:i') }}</td>
                    <td class="py-2"><div class="flex justify-end gap-2"><a href="{{ route('dashboard.artikel-admin.edit', $item) }}" class="btn-secondary">Edit</a><form method="POST" action="{{ route('dashboard.artikel-admin.destroy', $item) }}" onsubmit="return confirm('Hapus data ini?')">@csrf @method('DELETE')<button class="btn-danger">Hapus</button></form></div></td>
                </tr>
            @empty
                <tr><td colspan="5" class="py-6 text-center text-gray-500">Belum ada data.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $items->links() }}</div>
</div>
@endsection
