@extends('layouts.app')
@section('title', 'Nilai Utama')
@section('page-title', 'Nilai Utama')

@section('content')
<div class="card">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-lg font-semibold">Daftar Nilai Utama</h2>
        <a href="{{ route('dashboard.nilai-utama.create') }}" class="btn-primary">Tambah</a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b">
                    <th class="text-left py-2">Urutan</th>
                    <th class="text-left py-2">Icon</th>
                    <th class="text-left py-2">Judul</th>
                    <th class="text-left py-2">Deskripsi</th>
                    <th class="text-right py-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                <tr class="border-b">
                    <td class="py-2">{{ $item->urutan }}</td>
                    <td class="py-2">{{ $item->icon }}</td>
                    <td class="py-2 font-medium">{{ $item->judul }}</td>
                    <td class="py-2 text-gray-600">{{ \Illuminate\Support\Str::limit($item->deskripsi, 70) }}</td>
                    <td class="py-2">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('dashboard.nilai-utama.edit', $item) }}" class="btn-secondary">Edit</a>
                            <form method="POST" action="{{ route('dashboard.nilai-utama.destroy', $item) }}" onsubmit="return confirm('Hapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn-danger" type="submit">Hapus</button>
                            </form>
                        </div>
                    </td>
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
