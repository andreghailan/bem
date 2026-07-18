@extends('layouts.app')
@section('title', 'Pengguna')
@section('page-title', 'Manajemen Pengguna')

@section('content')
<div class="flex items-center justify-between mb-6">
    <form method="GET" class="flex gap-2">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama/email..." class="form-input py-2 text-sm w-56">
        <select name="role" class="form-input py-2 text-sm w-40">
            <option value="">Semua Role</option>
            @foreach($roles as $role)
                <option value="{{ $role->name }}" {{ request('role') === $role->name ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $role->name)) }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-secondary py-2 text-sm">Filter</button>
    </form>
    <a href="{{ route('dashboard.users.create') }}" class="btn-primary">
        <i class="fa-solid fa-plus"></i>
        Tambah User
    </a>
</div>

<div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 dark:bg-gray-700/50 border-b border-gray-100 dark:border-gray-700">
            <tr>
                <th class="text-left px-5 py-3 font-semibold text-gray-600 dark:text-gray-400">User</th>
                <th class="text-left px-5 py-3 font-semibold text-gray-600 dark:text-gray-400">Role</th>
                <th class="text-left px-5 py-3 font-semibold text-gray-600 dark:text-gray-400">Unit</th>
                <th class="text-left px-5 py-3 font-semibold text-gray-600 dark:text-gray-400">Bergabung</th>
                <th class="text-right px-5 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
            @forelse($users as $user)
            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/20">
                <td class="px-5 py-3.5">
                    <div class="flex items-center gap-3">
                        <img src="{{ $user->avatar_url }}" class="w-8 h-8 rounded-full object-cover" alt="">
                        <div>
                            <p class="font-medium text-gray-900 dark:text-white">{{ $user->name }}</p>
                            <p class="text-xs text-gray-400">{{ $user->email }}</p>
                        </div>
                    </div>
                </td>
                <td class="px-5 py-3.5">
                    @php $role = $user->getRoleNames()->first(); @endphp
                    <span class="text-xs px-2 py-1 rounded-full font-medium
                        @if($role === 'super_admin') bg-purple-100 text-purple-700
                        @elseif($role === 'admin') bg-blue-100 text-blue-700
                        @elseif($role === 'kementerian') bg-emerald-100 text-emerald-700
                        @elseif($role === 'departemen') bg-amber-100 text-amber-700
                        @else bg-gray-100 text-gray-600 @endif">
                        {{ ucfirst(str_replace('_', ' ', $role)) }}
                    </span>
                </td>
                <td class="px-5 py-3.5 text-gray-500 dark:text-gray-400 text-xs">
                    {{ $user->kementerian->name ?? '' }}
                    @if($user->departemen)Â· {{ $user->departemen->name }}@endif
                </td>
                <td class="px-5 py-3.5 text-gray-400 text-xs">{{ $user->created_at->format('d M Y') }}</td>
                <td class="px-5 py-3.5 text-right">
                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('dashboard.users.edit', $user) }}" class="text-indigo-600 hover:text-indigo-700 text-xs font-medium">Edit</a>
                        <form method="POST" action="{{ route('dashboard.users.destroy', $user) }}" onsubmit="return confirm('Hapus user ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-600 text-xs">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="px-5 py-10 text-center text-gray-400 text-sm">Tidak ada user</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $users->withQueryString()->links() }}</div>
@endsection
