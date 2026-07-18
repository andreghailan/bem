@extends('layouts.app')
@section('title', 'Departemen')
@section('page-title', 'Manajemen Departemen')

@section('content')
<div class="flex items-center justify-between mb-6">
    <form method="GET" class="flex gap-2">
        <select name="kementerian_id" onchange="this.form.submit()" class="form-input py-2 text-sm w-48">
            <option value="">Semua Kementerian</option>
            @foreach($kementerian as $kem)
                <option value="{{ $kem->id }}" {{ request('kementerian_id') == $kem->id ? 'selected' : '' }}>{{ $kem->name }}</option>
            @endforeach
        </select>
    </form>
    @hasrole('super_admin|admin')
    <a href="{{ route('dashboard.departemen.create') }}" class="btn-primary">
        <i class="fa-solid fa-plus"></i>
        Tambah Departemen
    </a>
    @endhasrole
</div>

<div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 dark:bg-gray-700/50 border-b border-gray-100 dark:border-gray-700">
            <tr>
                <th class="text-left px-5 py-3 font-semibold text-gray-600 dark:text-gray-400">Nama</th>
                <th class="text-left px-5 py-3 font-semibold text-gray-600 dark:text-gray-400">Kementerian</th>
                <th class="text-center px-5 py-3 font-semibold text-gray-600 dark:text-gray-400">Anggota</th>
                <th class="text-center px-5 py-3 font-semibold text-gray-600 dark:text-gray-400">Proyek</th>
                <th class="text-right px-5 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
            @forelse($departemen as $dep)
            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30">
                <td class="px-5 py-3.5">
                    <p class="font-medium text-gray-900 dark:text-white">{{ $dep->name }}</p>
                    @if($dep->description)
                        <p class="text-xs text-gray-400 mt-0.5 line-clamp-1">{{ $dep->description }}</p>
                    @endif
                </td>
                <td class="px-5 py-3.5 text-gray-600 dark:text-gray-400">{{ $dep->kementerian->name ?? '-' }}</td>
                <td class="px-5 py-3.5 text-center">
                    <span class="{{ $dep->users_count >= $dep->max_members ? 'text-red-500' : 'text-gray-600 dark:text-gray-400' }}">
                        {{ $dep->users_count }}/{{ $dep->max_members }}
                    </span>
                </td>
                <td class="px-5 py-3.5 text-center text-gray-600 dark:text-gray-400">{{ $dep->projects_count }}</td>
                <td class="px-5 py-3.5 text-right">
                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('dashboard.departemen.show', $dep) }}" class="text-indigo-600 hover:text-indigo-700 text-xs font-medium">Detail</a>
                        @hasrole('super_admin|admin')
                        <a href="{{ route('dashboard.departemen.edit', $dep) }}" class="text-gray-500 hover:text-gray-700 text-xs">Edit</a>
                        <form method="POST" action="{{ route('dashboard.departemen.destroy', $dep) }}" onsubmit="return confirm('Hapus departemen ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-600 text-xs">Hapus</button>
                        </form>
                        @endhasrole
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="px-5 py-10 text-center text-gray-400 text-sm">Tidak ada departemen</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $departemen->links() }}</div>
@endsection
