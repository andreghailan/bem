@extends('layouts.app')
@section('title', 'Edit User')
@section('page-title', 'Edit User')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
        <form method="POST" action="{{ route('dashboard.users.update', $user) }}" class="space-y-5" x-data="{ role: '{{ $user->getRoleNames()->first() }}' }">
            @csrf @method('PUT')
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Nama</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="form-input">
                </div>
                <div>
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="form-input">
                </div>
            </div>
            <div>
                <label class="form-label">Role</label>
                <select name="role" x-model="role" required class="form-input">
                    @foreach($roles as $r)
                        <option value="{{ $r->name }}" {{ $user->hasRole($r->name) ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $r->name)) }}</option>
                    @endforeach
                </select>
            </div>
            <div x-show="role !== 'super_admin'">
                <label class="form-label">Kementerian</label>
                <select name="kementerian_id" class="form-input">
                    <option value="">Tidak ada</option>
                    @foreach($kementerian as $kem)
                        <option value="{{ $kem->id }}" {{ $user->kementerian_id == $kem->id ? 'selected' : '' }}>{{ $kem->name }}</option>
                    @endforeach
                </select>
            </div>
            <div x-show="role === 'departemen'">
                <label class="form-label">Departemen</label>
                <select name="departemen_id" class="form-input">
                    <option value="">Tidak ada</option>
                    @foreach($departemen as $dep)
                        <option value="{{ $dep->id }}" {{ $user->departemen_id == $dep->id ? 'selected' : '' }}>{{ $dep->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Password Baru (kosongkan jika tidak diubah)</label>
                    <input type="password" name="password" class="form-input">
                </div>
                <div>
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" class="form-input">
                </div>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary">Perbarui</button>
                <a href="{{ route('dashboard.users.index') }}" class="btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
