@extends('layouts.app')
@section('title', 'Tambah User')
@section('page-title', 'Tambah User')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
        <form method="POST" action="{{ route('dashboard.users.store') }}" class="space-y-5" x-data="{ role: '{{ old('role') }}' }">
            @csrf
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Nama <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="form-input">
                </div>
                <div>
                    <label class="form-label">Email <span class="text-red-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="form-input">
                </div>
            </div>
            <div>
                <label class="form-label">Role <span class="text-red-500">*</span></label>
                <select name="role" x-model="role" required class="form-input">
                    <option value="">Pilih role...</option>
                    @foreach($roles as $r)
                        <option value="{{ $r->name }}">{{ ucfirst(str_replace('_', ' ', $r->name)) }}</option>
                    @endforeach
                </select>
            </div>
            <div x-show="role === 'kementerian' || role === 'departemen' || role === 'admin'">
                <label class="form-label">Kementerian</label>
                <select name="kementerian_id" class="form-input" id="kemSelect">
                    <option value="">Pilih kementerian...</option>
                    @foreach($kementerian as $kem)
                        <option value="{{ $kem->id }}" {{ old('kementerian_id') == $kem->id ? 'selected' : '' }}>{{ $kem->name }}</option>
                    @endforeach
                </select>
            </div>
            <div x-show="role === 'departemen'">
                <label class="form-label">Departemen</label>
                <select name="departemen_id" class="form-input">
                    <option value="">Pilih departemen...</option>
                    @foreach($departemen as $dep)
                        <option value="{{ $dep->id }}" {{ old('departemen_id') == $dep->id ? 'selected' : '' }}>{{ $dep->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Password <span class="text-red-500">*</span></label>
                    <input type="password" name="password" required class="form-input">
                </div>
                <div>
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" required class="form-input">
                </div>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary">Buat User</button>
                <a href="{{ route('dashboard.users.index') }}" class="btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
