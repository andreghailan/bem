<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use App\Models\TaskActivityLog;
use App\Models\TaskAttachment;
use App\Models\TaskComment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'required|in:low,medium,high,critical',
            'status' => 'required|in:todo,in_progress,review,done',
            'assignee_id' => 'nullable|exists:users,id',
            'sprint_id' => 'nullable|exists:sprints,id',
            'due_date' => 'nullable|date',
            'label' => 'nullable|string|max:100',
        ]);

        $task = Task::create([
            ...$request->only(['project_id', 'title', 'description', 'priority', 'status', 'assignee_id', 'sprint_id', 'due_date', 'label']),
            'reporter_id' => Auth::id(),
            'position' => Task::where('project_id', $request->project_id)->where('status', $request->status)->count(),
        ]);

        // Handle file attachments
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('task-attachments', 'public');
                TaskAttachment::create([
                    'task_id' => $task->id,
                    'file_path' => $path,
                    'file_name' => $file->getClientOriginalName(),
                    'file_type' => $file->getMimeType(),
                    'uploaded_by' => Auth::id(),
                ]);
            }
        }

        TaskActivityLog::create([
            'task_id' => $task->id,
            'user_id' => Auth::id(),
            'action' => 'created',
            'description' => 'Task dibuat',
        ]);

        return redirect()->back()->with('success', 'Task berhasil dibuat.');
    }

    public function show(Task $task)
    {
        $task->load(['project.departemen', 'assignee', 'reporter', 'sprint', 'comments.user', 'activityLogs.user', 'attachments', 'subtasks.assignee']);
        $members = $task->project->departemen->users;
        $sprints = $task->project->sprints;
        return view('dashboard.tasks.show', compact('task', 'members', 'sprints'));
    }

    public function update(Request $request, Task $task)
    {
        $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'sometimes|required|in:low,medium,high,critical',
            'status' => 'sometimes|required|in:todo,in_progress,review,done',
            'assignee_id' => 'nullable|exists:users,id',
            'sprint_id' => 'nullable|exists:sprints,id',
            'due_date' => 'nullable|date',
            'label' => 'nullable|string|max:100',
        ]);

        $old = $task->only(['status', 'priority', 'assignee_id']);
        $task->update($request->only(['title', 'description', 'priority', 'status', 'assignee_id', 'sprint_id', 'due_date', 'label']));
        $new = $task->only(['status', 'priority', 'assignee_id']);

        $changes = array_diff_assoc($new, $old);
        if (!empty($changes)) {
            TaskActivityLog::create([
                'task_id' => $task->id,
                'user_id' => Auth::id(),
                'action' => 'updated',
                'description' => 'Task diperbarui',
                'old_values' => $old,
                'new_values' => $new,
            ]);
        }

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'task' => $task->fresh()]);
        }
        return redirect()->back()->with('success', 'Task berhasil diperbarui.');
    }

    public function destroy(Task $task)
    {
        $projectId = $task->project_id;
        $task->delete();
        return redirect()->route('dashboard.projects.show', $projectId)->with('success', 'Task berhasil dihapus.');
    }

    public function updateStatus(Request $request, Task $task)
    {
        $request->validate(['status' => 'required|in:todo,in_progress,review,done']);
        $old = $task->status;
        $task->update(['status' => $request->status]);

        TaskActivityLog::create([
            'task_id' => $task->id,
            'user_id' => Auth::id(),
            'action' => 'status_changed',
            'description' => "Status berubah dari {$old} ke {$request->status}",
            'old_values' => ['status' => $old],
            'new_values' => ['status' => $request->status],
        ]);

        return response()->json(['success' => true]);
    }

    public function comment(Request $request, Task $task)
    {
        $request->validate(['body' => 'required|string|max:5000']);
        TaskComment::create([
            'task_id' => $task->id,
            'user_id' => Auth::id(),
            'body' => $request->body,
        ]);
        return redirect()->back()->with('success', 'Komentar ditambahkan.');
    }
}
