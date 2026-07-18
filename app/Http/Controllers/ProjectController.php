<?php

namespace App\Http\Controllers;

use App\Models\Departemen;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Project::with(['departemen.kementerian', 'creator'])->withCount('tasks');

        if ($user->hasRole('kementerian')) {
            $depIds = Departemen::where('kementerian_id', $user->kementerian_id)->pluck('id');
            $query->whereIn('departemen_id', $depIds);
        } elseif ($user->hasRole('departemen')) {
            $query->where('departemen_id', $user->departemen_id);
        }

        $projects = $query->latest()->paginate(15);
        return view('dashboard.projects.index', compact('projects'));
    }

    public function create()
    {
        $user = Auth::user();
        if ($user->hasRole('departemen')) {
            $departemen = Departemen::where('id', $user->departemen_id)->get();
        } elseif ($user->hasRole('kementerian')) {
            $departemen = Departemen::where('kementerian_id', $user->kementerian_id)->get();
        } else {
            $departemen = Departemen::with('kementerian')->orderBy('name')->get();
        }
        return view('dashboard.projects.create', compact('departemen'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'departemen_id' => 'required|exists:departemen,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        Project::create([
            ...$request->only(['departemen_id', 'name', 'description', 'start_date', 'end_date']),
            'status' => 'active',
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('dashboard.projects.index')->with('success', 'Proyek berhasil dibuat.');
    }

    public function show(Project $project)
    {
        $this->authorizeProjectAccess($project);
        $project->load(['departemen.kementerian', 'sprints', 'creator']);
        $tasks = Task::where('project_id', $project->id)
            ->with(['assignee', 'subtasks'])
            ->whereNull('parent_id')
            ->orderBy('position')
            ->get()
            ->groupBy('status');

        $members = $project->departemen->users;

        return view('dashboard.projects.show', compact('project', 'tasks', 'members'));
    }

    public function edit(Project $project)
    {
        $this->authorizeProjectAccess($project);
        $departemen = Departemen::with('kementerian')->orderBy('name')->get();
        return view('dashboard.projects.edit', compact('project', 'departemen'));
    }

    public function update(Request $request, Project $project)
    {
        $this->authorizeProjectAccess($project);
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'status' => 'required|in:active,on_hold,completed,cancelled',
        ]);

        $project->update($request->only(['name', 'description', 'start_date', 'end_date', 'status']));
        return redirect()->route('dashboard.projects.show', $project)->with('success', 'Proyek berhasil diperbarui.');
    }

    public function destroy(Project $project)
    {
        $this->authorizeProjectAccess($project);
        $project->delete();
        return redirect()->route('dashboard.projects.index')->with('success', 'Proyek berhasil dihapus.');
    }

    private function authorizeProjectAccess(Project $project): void
    {
        $user = Auth::user();
        if ($user->hasRole('kementerian')) {
            $depIds = Departemen::where('kementerian_id', $user->kementerian_id)->pluck('id');
            if (!$depIds->contains($project->departemen_id)) abort(403);
        } elseif ($user->hasRole('departemen')) {
            if ($project->departemen_id !== $user->departemen_id) abort(403);
        }
    }
}
