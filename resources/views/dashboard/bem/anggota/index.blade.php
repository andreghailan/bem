@extends('layouts.app')
@section('title', 'Anggota BEM')
@section('page-title', 'Anggota BEM')

@section('content')
<div class="card">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-lg font-semibold">Daftar Anggota</h2>
        <a href="{{ route('dashboard.anggota.create') }}" class="btn-primary">Tambah</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead><tr class="border-b"><th class="py-2 text-left">Urutan</th><th class="py-2 text-left">Nama</th><th class="py-2 text-left">Jabatan</th><th class="py-2 text-left">Departemen</th><th class="py-2 text-left">Aktif</th><th class="py-2 text-right">Aksi</th></tr></thead>
            <tbody>
            @forelse($items as $item)
                <tr class="border-b">
                    <td class="py-2">{{ $item->urutan }}</td><td class="py-2">{{ $item->nama }}</td><td class="py-2">{{ $item->jabatan }}</td><td class="py-2">{{ $item->departemen }}</td>
                    <td class="py-2">{{ $item->is_active ? 'Ya' : 'Tidak' }}</td>
                    <td class="py-2"><div class="flex justify-end gap-2"><a href="{{ route('dashboard.anggota.edit', $item) }}" class="btn-secondary">Edit</a><form method="POST" action="{{ route('dashboard.anggota.destroy', $item) }}" onsubmit="return confirm('Hapus data ini?')">@csrf @method('DELETE')<button class="btn-danger">Hapus</button></form></div></td>
                </tr>
            @empty
                <tr><td colspan="6" class="py-6 text-center text-gray-500">Belum ada data.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $items->links() }}</div>
</div>
@endsection
