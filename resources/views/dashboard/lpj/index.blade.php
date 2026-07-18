@extends('layouts.app')

@section('title', 'LPJ')
@section('page-title', 'Laporan Pertanggungjawaban (LPJ)')

@section('content')
<div class="space-y-4">
    <div class="flex items-center justify-between gap-3 flex-wrap">
        <p class="text-sm text-gray-600 dark:text-gray-300">
            @if(auth()->user()->isAdminLevel())
                Menampilkan seluruh LPJ departemen dan kementerian.
            @elseif(auth()->user()->hasRole('kementerian'))
                Menampilkan LPJ dari departemen dalam kementerian Anda.
            @else
                Menampilkan LPJ yang Anda upload.
            @endif
        </p>
        <a href="{{ route('dashboard.lpj.create') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700">
            Upload LPJ
        </a>
    </div>

    <form method="GET" class="grid md:grid-cols-4 gap-2">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul atau keterangan LPJ..." class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-100 md:col-span-2">
        <select name="sumber" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-100">
            <option value="">Semua Sumber</option>
            @foreach(['departemen' => 'Departemen', 'kementerian' => 'Kementerian', 'admin' => 'Admin'] as $key => $label)
                <option value="{{ $key }}" @selected(request('sumber') === $key)>{{ $label }}</option>
            @endforeach
        </select>
        <div class="flex gap-2">
            <select name="status" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-100">
                <option value="">Semua Status</option>
                @foreach(['pending' => 'Pending', 'review' => 'Review', 'approved' => 'Approved', 'rejected' => 'Rejected'] as $key => $label)
                    <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 rounded-lg bg-gray-900 text-white text-sm">Filter</button>
        </div>
    </form>

    <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 dark:bg-gray-700/50 text-gray-600 dark:text-gray-300">
                    <tr>
                        <th class="px-4 py-3 text-left">Judul</th>
                        <th class="px-4 py-3 text-left">Sumber</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-left">Uploader</th>
                        <th class="px-4 py-3 text-left">Tanggal</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                @forelse($reports as $report)
                    <tr>
                        <td class="px-4 py-3">
                            <p class="font-medium text-gray-900 dark:text-gray-100">{{ $report->judul }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ \Illuminate\Support\Str::limit($report->keterangan, 80) ?: '-' }}</p>
                        </td>
                        <td class="px-4 py-3 text-gray-700 dark:text-gray-200">
                            @if($report->uploader_role === 'departemen')
                                Departemen: {{ $report->departemen->name ?? '-' }}
                            @elseif($report->uploader_role === 'kementerian')
                                Kementerian: {{ $report->kementerian->name ?? '-' }}
                            @else
                                Admin
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            @php
                                $statusClass = match($report->status) {
                                    'approved' => 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-300',
                                    'rejected' => 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-300',
                                    'review' => 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-300',
                                    default => 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-200',
                                };
                            @endphp
                            <span class="inline-flex px-2 py-1 rounded-full text-xs font-medium {{ $statusClass }}">{{ ucfirst($report->status ?? 'pending') }}</span>
                        </td>
                        <td class="px-4 py-3 text-gray-700 dark:text-gray-200">{{ $report->uploader->name ?? '-' }}</td>
                        <td class="px-4 py-3 text-gray-700 dark:text-gray-200">{{ $report->created_at->format('d M Y H:i') }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('dashboard.lpj.show', $report) }}" class="px-3 py-1.5 rounded-md border border-gray-300 dark:border-gray-600 text-xs">Lihat</a>
                                <a href="{{ route('dashboard.lpj.download', $report) }}" class="px-3 py-1.5 rounded-md bg-indigo-600 text-white text-xs">Download</a>
                                @if(auth()->user()->isAdminLevel() || $report->uploaded_by === auth()->id())
                                <form method="POST" action="{{ route('dashboard.lpj.destroy', $report) }}" onsubmit="return confirm('Hapus LPJ ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-md bg-red-600 text-white text-xs">Hapus</button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-gray-500 dark:text-gray-400">Belum ada LPJ yang dapat ditampilkan.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>{{ $reports->links() }}</div>
</div>
@endsection
