@extends('layouts.app')
@section('title', 'Kalender Kegiatan')
@section('page-title', 'Kalender Kegiatan')

@section('content')
<div class="card">
    <div class="flex justify-between items-center mb-4"><h2 class="text-lg font-semibold">Daftar Event</h2><a href="{{ route('dashboard.kalender.create') }}" class="btn-primary">Tambah</a></div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead><tr class="border-b"><th class="py-2 text-left">Judul</th><th class="py-2 text-left">Tanggal</th><th class="py-2 text-left">Tipe</th><th class="py-2 text-left">Publish</th><th class="py-2 text-right">Aksi</th></tr></thead>
            <tbody>
                @forelse($items as $item)
                <tr class="border-b"><td class="py-2">{{ $item->judul_event }}</td><td class="py-2">{{ optional($item->tanggal_mulai)->format('d-m-Y') }}{{ $item->tanggal_selesai ? ' s/d ' . optional($item->tanggal_selesai)->format('d-m-Y') : '' }}</td><td class="py-2">{{ $item->tipe }}</td><td class="py-2">{{ $item->is_published ? 'Ya' : 'Tidak' }}</td><td class="py-2"><div class="flex justify-end gap-2"><a href="{{ route('dashboard.kalender.edit', $item) }}" class="btn-secondary">Edit</a><form method="POST" action="{{ route('dashboard.kalender.destroy', $item) }}" onsubmit="return confirm('Hapus data ini?')">@csrf @method('DELETE')<button class="btn-danger">Hapus</button></form></div></td></tr>
                @empty
                <tr><td colspan="5" class="py-6 text-center text-gray-500">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $items->links() }}</div>
</div>
@endsection
