@extends('layouts.app')

@section('title', 'Detail LPJ')
@section('page-title', 'Detail LPJ')

@section('content')
<div class="max-w-3xl space-y-4">
    <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl p-6 space-y-4">
        <div>
            <p class="text-xs uppercase tracking-wide text-gray-500">Judul</p>
            <h2 class="text-xl font-semibold">{{ $lpj->judul }}</h2>
        </div>

        <div class="grid sm:grid-cols-2 gap-4 text-sm">
            <div>
                <p class="text-xs uppercase tracking-wide text-gray-500">Uploader</p>
                <p>{{ $lpj->uploader->name ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs uppercase tracking-wide text-gray-500">Sumber</p>
                <p>
                    @if($lpj->uploader_role === 'departemen')
                        Departemen: {{ $lpj->departemen->name ?? '-' }}
                    @elseif($lpj->uploader_role === 'kementerian')
                        Kementerian: {{ $lpj->kementerian->name ?? '-' }}
                    @else
                        Admin
                    @endif
                </p>
            </div>
            <div>
                <p class="text-xs uppercase tracking-wide text-gray-500">Tanggal Upload</p>
                <p>{{ $lpj->created_at->format('d M Y H:i') }}</p>
            </div>
            <div>
                <p class="text-xs uppercase tracking-wide text-gray-500">Role Uploader</p>
                <p class="capitalize">{{ $lpj->uploader_role }}</p>
            </div>
            <div>
                <p class="text-xs uppercase tracking-wide text-gray-500">Status Approval</p>
                <p class="capitalize">{{ $lpj->status ?? 'pending' }}</p>
            </div>
            <div>
                <p class="text-xs uppercase tracking-wide text-gray-500">Direview Oleh</p>
                <p>{{ $lpj->reviewer->name ?? '-' }}</p>
            </div>
        </div>

        <div>
            <p class="text-xs uppercase tracking-wide text-gray-500">Keterangan</p>
            <p class="text-sm text-gray-700 dark:text-gray-300 whitespace-pre-line">{{ $lpj->keterangan ?: '-' }}</p>
        </div>

        <div class="flex items-center gap-2 pt-2">
            <a href="{{ route('dashboard.lpj.download', $lpj) }}" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700">Download File</a>
            <a href="{{ route('dashboard.lpj.index') }}" class="px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 text-sm">Kembali</a>
        </div>

        @if(auth()->user()->isAdminLevel())
        <form method="POST" action="{{ route('dashboard.lpj.updateStatus', $lpj) }}" class="pt-3 border-t border-gray-200 dark:border-gray-700">
            @csrf
            @method('PATCH')
            <div class="flex flex-wrap items-center gap-2">
                <label class="text-sm font-medium">Ubah Status:</label>
                <select name="status" class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100">
                    @foreach(['pending', 'review', 'approved', 'rejected'] as $status)
                        <option value="{{ $status }}" @selected(($lpj->status ?? 'pending') === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-4 py-2 rounded-lg bg-green-600 text-white text-sm font-medium hover:bg-green-700">Simpan Status</button>
            </div>
            @if($lpj->reviewed_at)
                <p class="text-xs text-gray-500 mt-2">Terakhir direview: {{ $lpj->reviewed_at->format('d M Y H:i') }}</p>
            @endif
        </form>
        @endif
    </div>
</div>
@endsection
