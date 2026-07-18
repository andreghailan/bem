@extends('layouts.app')
@section('title', $project->name)
@section('page-title', $project->name)

@push('styles')
<style>
.kanban-col { min-height: 200px; }
.task-card { cursor: grab; }
.task-card:active { cursor: grabbing; }
.sortable-ghost { opacity: 0.4; background: #e0e7ff; border-radius: 12px; }
</style>
@endpush

@section('content')
<!-- Header -->
<div class="flex items-center justify-between mb-6">
    <div>
        <div class="flex items-center gap-2 text-sm text-gray-400 mb-1">
            <a href="{{ route('dashboard.projects.index') }}" class="hover:text-indigo-600">Proyek</a>
            <span>â€º</span>
            <span class="text-gray-600 dark:text-gray-300">{{ $project->name }}</span>
        </div>
        <p class="text-sm text-gray-500">{{ $project->departemen->name }} Â· {{ $project->departemen->kementerian->name ?? '' }}</p>
    </div>
    <div class="flex items-center gap-2">
        <span class="text-xs px-3 py-1 rounded-full font-medium
            @if($project->status === 'active') bg-emerald-100 text-emerald-700
            @else bg-gray-100 text-gray-600 @endif">
            {{ ucfirst(str_replace('_', ' ', $project->status)) }}
        </span>
        <!-- Add task modal trigger -->
        <button onclick="document.getElementById('addTaskModal').classList.remove('hidden')" class="btn-primary text-sm">
            + Task
        </button>
        <a href="{{ route('dashboard.projects.edit', $project) }}" class="btn-secondary text-sm">Edit</a>
    </div>
</div>

<!-- Kanban Board -->
<div class="flex gap-4 overflow-x-auto pb-4" id="kanbanBoard">
    @php
    $columns = [
        'todo' => ['label' => 'To Do', 'color' => 'bg-gray-100 dark:bg-gray-700', 'dot' => 'bg-gray-400'],
        'in_progress' => ['label' => 'In Progress', 'color' => 'bg-blue-50 dark:bg-blue-900/20', 'dot' => 'bg-blue-500'],
        'review' => ['label' => 'Review', 'color' => 'bg-yellow-50 dark:bg-yellow-900/20', 'dot' => 'bg-yellow-500'],
        'done' => ['label' => 'Done', 'color' => 'bg-green-50 dark:bg-green-900/20', 'dot' => 'bg-green-500'],
    ];
    @endphp

    @foreach($columns as $status => $col)
    <div class="flex-shrink-0 w-72">
        <!-- Column header -->
        <div class="flex items-center gap-2 mb-3 px-1">
            <div class="w-2.5 h-2.5 rounded-full {{ $col['dot'] }}"></div>
            <h3 class="font-semibold text-sm text-gray-700 dark:text-gray-300">{{ $col['label'] }}</h3>
            <span class="ml-auto text-xs bg-gray-200 dark:bg-gray-600 text-gray-600 dark:text-gray-300 px-1.5 py-0.5 rounded-full">
                {{ isset($tasks[$status]) ? $tasks[$status]->count() : 0 }}
            </span>
        </div>
        <!-- Column cards -->
        <div class="kanban-col space-y-2.5 p-1" data-status="{{ $status }}" id="col-{{ $status }}">
            @foreach($tasks[$status] ?? [] as $task)
            <div class="task-card bg-white dark:bg-gray-800 rounded-xl p-3.5 shadow-sm border border-gray-100 dark:border-gray-700 hover:shadow-md transition-all"
                 data-id="{{ $task->id }}">
                <!-- Priority & label -->
                <div class="flex items-center gap-1.5 mb-2">
                    <div class="w-2 h-2 rounded-full shrink-0
                        @if($task->priority === 'critical') bg-red-500
                        @elseif($task->priority === 'high') bg-orange-400
                        @elseif($task->priority === 'medium') bg-yellow-400
                        @else bg-green-400 @endif"></div>
                    @if($task->label)
                        <span class="text-xs bg-indigo-50 text-indigo-600 px-1.5 py-0.5 rounded">{{ $task->label }}</span>
                    @endif
                    @if($task->subtasks->count() > 0)
                        <span class="text-xs text-gray-400 ml-auto">{{ $task->subtasks->where('status','done')->count() }}/{{ $task->subtasks->count() }} sub</span>
                    @endif
                </div>
                <!-- Title -->
                <a href="{{ route('dashboard.tasks.show', $task) }}" class="block font-medium text-gray-900 dark:text-white text-sm hover:text-indigo-600 transition-colors leading-snug">{{ $task->title }}</a>
                <!-- Footer -->
                <div class="flex items-center gap-2 mt-2.5">
                    @if($task->due_date)
                    <span class="text-xs flex items-center gap-1 {{ $task->due_date->isPast() ? 'text-red-500' : 'text-gray-400' }}">
                        <i class="fa-solid fa-calendar"></i>
                        {{ $task->due_date->format('d M') }}
                    </span>
                    @endif
                    <div class="ml-auto flex items-center -space-x-1.5">
                        @if($task->assignee)
                            <img src="{{ $task->assignee->avatar_url }}" class="w-6 h-6 rounded-full border-2 border-white dark:border-gray-800 object-cover" title="{{ $task->assignee->name }}">
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endforeach
</div>

<!-- Add Task Modal -->
<div id="addTaskModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl w-full max-w-lg p-6">
        <div class="flex items-center justify-between mb-5">
            <h3 class="font-semibold text-gray-900 dark:text-white">Tambah Task</h3>
            <button onclick="document.getElementById('addTaskModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <form method="POST" action="{{ route('dashboard.tasks.store') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="project_id" value="{{ $project->id }}">
            <div>
                <label class="form-label">Judul <span class="text-red-500">*</span></label>
                <input type="text" name="title" required class="form-input" placeholder="Judul task...">
            </div>
            <div>
                <label class="form-label">Deskripsi</label>
                <textarea name="description" rows="2" class="form-input" placeholder="Deskripsi singkat..."></textarea>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="form-label">Status</label>
                    <select name="status" class="form-input">
                        <option value="todo">To Do</option>
                        <option value="in_progress">In Progress</option>
                        <option value="review">Review</option>
                        <option value="done">Done</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">Prioritas</label>
                    <select name="priority" class="form-input">
                        <option value="low">Low</option>
                        <option value="medium" selected>Medium</option>
                        <option value="high">High</option>
                        <option value="critical">Critical</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="form-label">Assignee</label>
                    <select name="assignee_id" class="form-input">
                        <option value="">Tidak ada</option>
                        @foreach($members as $member)
                            <option value="{{ $member->id }}">{{ $member->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label">Deadline</label>
                    <input type="date" name="due_date" class="form-input">
                </div>
            </div>
            <div>
                <label class="form-label">Label</label>
                <input type="text" name="label" class="form-input" placeholder="frontend, backend, desain...">
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary flex-1">Tambah Task</button>
                <button type="button" onclick="document.getElementById('addTaskModal').classList.add('hidden')" class="btn-secondary">Batal</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script src="{{ asset('vendor/sortablejs/Sortable.min.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const columns = document.querySelectorAll('.kanban-col');
    columns.forEach(col => {
        new Sortable(col, {
            group: 'kanban',
            animation: 150,
            ghostClass: 'sortable-ghost',
            onEnd: function(evt) {
                const taskId = evt.item.dataset.id;
                const newStatus = evt.to.dataset.status;
                fetch(`/tasks/${taskId}/status`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                    },
                    body: JSON.stringify({ status: newStatus })
                });
            }
        });
    });
});
</script>
@endpush
@endsection
