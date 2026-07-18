@extends('layouts.app')
@section('title', $task->title)
@section('page-title', 'Detail Task')

@section('content')
<div class="max-w-5xl grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Main Content -->
    <div class="lg:col-span-2 space-y-5">
        <!-- Task header -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
            <div class="flex items-start gap-3 mb-4">
                <div class="flex-1">
                    <div class="flex items-center gap-2 text-xs text-gray-400 mb-2">
                        <a href="{{ route('dashboard.projects.show', $task->project) }}" class="hover:text-indigo-600">{{ $task->project->name }}</a>
                        <span>â€º</span>
                        <span>Task #{{ $task->id }}</span>
                    </div>
                    <h1 class="text-xl font-bold text-gray-900 dark:text-white">{{ $task->title }}</h1>
                </div>
                <form method="POST" action="{{ route('dashboard.tasks.update', $task) }}">
                    @csrf @method('PUT')
                    <select name="status" onchange="this.form.submit()" class="text-sm border border-gray-200 dark:border-gray-600 rounded-lg px-3 py-1.5 dark:bg-gray-700">
                        @foreach(['todo' => 'To Do', 'in_progress' => 'In Progress', 'review' => 'Review', 'done' => 'Done'] as $val => $label)
                            <option value="{{ $val }}" {{ $task->status === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </form>
            </div>

            @if($task->description)
                <div class="prose prose-sm dark:prose-invert max-w-none text-gray-600 dark:text-gray-300">
                    {!! nl2br(e($task->description)) !!}
                </div>
            @endif

            @if($task->attachments->count() > 0)
                <div class="mt-4 pt-4 border-t border-gray-100 dark:border-gray-700">
                    <p class="text-xs font-semibold text-gray-500 mb-2">Lampiran</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach($task->attachments as $att)
                            <a href="{{ asset('storage/'.$att->file_path) }}" target="_blank"
                               class="flex items-center gap-1.5 text-xs bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 px-3 py-1.5 rounded-lg hover:bg-indigo-50 hover:text-indigo-600 transition-colors">
                                <i class="fa-solid fa-paperclip"></i>
                                {{ $att->file_name }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- Subtasks -->
        @if($task->subtasks->count() > 0)
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-5">
            <h3 class="font-semibold text-gray-900 dark:text-white text-sm mb-3">Sub-task ({{ $task->subtasks->where('status','done')->count() }}/{{ $task->subtasks->count() }})</h3>
            <div class="space-y-2">
                @foreach($task->subtasks as $sub)
                <div class="flex items-center gap-2">
                    <div class="w-2 h-2 rounded-full {{ $sub->status === 'done' ? 'bg-green-500' : 'bg-gray-300' }}"></div>
                    <span class="text-sm text-gray-700 dark:text-gray-300 {{ $sub->status === 'done' ? 'line-through text-gray-400' : '' }}">{{ $sub->title }}</span>
                    <a href="{{ route('dashboard.tasks.show', $sub) }}" class="ml-auto text-xs text-indigo-600 hover:text-indigo-700">Buka</a>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Comments -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-5">
            <h3 class="font-semibold text-gray-900 dark:text-white text-sm mb-4">Komentar ({{ $task->comments->count() }})</h3>

            <div class="space-y-4 mb-5">
                @foreach($task->comments as $comment)
                <div class="flex gap-3">
                    <img src="{{ $comment->user->avatar_url }}" class="w-8 h-8 rounded-full object-cover shrink-0" alt="">
                    <div class="flex-1 bg-gray-50 dark:bg-gray-700/50 rounded-xl p-3">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="text-sm font-medium text-gray-900 dark:text-white">{{ $comment->user->name }}</span>
                            <span class="text-xs text-gray-400">{{ $comment->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-sm text-gray-700 dark:text-gray-300">{{ $comment->body }}</p>
                    </div>
                </div>
                @endforeach
            </div>

            <form method="POST" action="{{ route('dashboard.tasks.comment', $task) }}" class="flex gap-3">
                @csrf
                <img src="{{ auth()->user()->avatar_url }}" class="w-8 h-8 rounded-full object-cover shrink-0" alt="">
                <div class="flex-1 flex gap-2">
                    <input type="text" name="body" required placeholder="Tulis komentar..." class="flex-1 form-input py-2 text-sm">
                    <button type="submit" class="btn-primary py-2 px-4 text-sm">Kirim</button>
                </div>
            </form>
        </div>

        <!-- Activity Log -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-5">
            <h3 class="font-semibold text-gray-900 dark:text-white text-sm mb-3">Aktivitas</h3>
            <div class="space-y-3">
                @foreach($task->activityLogs->sortByDesc('created_at')->take(10) as $log)
                <div class="flex gap-2 text-xs text-gray-500">
                    <img src="{{ $log->user->avatar_url }}" class="w-5 h-5 rounded-full object-cover shrink-0 mt-0.5" alt="">
                    <span><strong class="text-gray-700 dark:text-gray-300">{{ $log->user->name }}</strong> {{ $log->description }}</span>
                    <span class="ml-auto whitespace-nowrap">{{ $log->created_at->diffForHumans() }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Sidebar details -->
    <div class="space-y-4">
        <!-- Task edit form -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-5">
            <h3 class="font-semibold text-sm text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-4">Detail</h3>
            <form method="POST" action="{{ route('dashboard.tasks.update', $task) }}" class="space-y-4">
                @csrf @method('PUT')
                <div>
                    <label class="form-label text-xs">Assignee</label>
                    <select name="assignee_id" class="form-input text-sm">
                        <option value="">Pilih...</option>
                        @foreach($members as $member)
                            <option value="{{ $member->id }}" {{ $task->assignee_id == $member->id ? 'selected' : '' }}>{{ $member->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label text-xs">Prioritas</label>
                    <select name="priority" class="form-input text-sm">
                        @foreach(['low' => 'Low', 'medium' => 'Medium', 'high' => 'High', 'critical' => 'Critical'] as $val => $label)
                            <option value="{{ $val }}" {{ $task->priority === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label text-xs">Sprint</label>
                    <select name="sprint_id" class="form-input text-sm">
                        <option value="">Tidak ada</option>
                        @foreach($sprints as $sprint)
                            <option value="{{ $sprint->id }}" {{ $task->sprint_id == $sprint->id ? 'selected' : '' }}>{{ $sprint->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label text-xs">Deadline</label>
                    <input type="date" name="due_date" value="{{ $task->due_date?->format('Y-m-d') }}" class="form-input text-sm">
                </div>
                <div>
                    <label class="form-label text-xs">Label</label>
                    <input type="text" name="label" value="{{ $task->label }}" class="form-input text-sm">
                </div>
                <button type="submit" class="w-full btn-primary text-sm py-2">Simpan Perubahan</button>
            </form>
        </div>

        <!-- Reporter info -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-5 text-sm">
            <div class="flex items-center gap-2 mb-2">
                <span class="text-xs text-gray-500">Reporter</span>
            </div>
            <div class="flex items-center gap-2">
                <img src="{{ $task->reporter->avatar_url }}" class="w-7 h-7 rounded-full object-cover" alt="">
                <span class="text-gray-700 dark:text-gray-300">{{ $task->reporter->name }}</span>
            </div>
            <div class="mt-3 pt-3 border-t border-gray-100 dark:border-gray-700 text-xs text-gray-400 space-y-1">
                <p>Dibuat: {{ $task->created_at->format('d M Y H:i') }}</p>
                <p>Diperbarui: {{ $task->updated_at->format('d M Y H:i') }}</p>
            </div>
        </div>

        <!-- Delete -->
        <form method="POST" action="{{ route('dashboard.tasks.destroy', $task) }}" onsubmit="return confirm('Hapus task ini?')">
            @csrf @method('DELETE')
            <button type="submit" class="w-full py-2 text-sm text-red-500 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-xl transition-colors border border-red-200 dark:border-red-800">
                Hapus Task
            </button>
        </form>
    </div>
</div>
@endsection
