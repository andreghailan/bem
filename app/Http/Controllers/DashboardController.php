<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use App\Models\Departemen;
use App\Models\Kementerian;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->hasRole('super_admin') || $user->hasRole('admin')) {
            return $this->adminDashboard();
        }

        if ($user->hasRole('kementerian')) {
            return $this->kementerianDashboard($user);
        }

        if ($user->hasRole('departemen')) {
            return $this->departemenDashboard($user);
        }

        return redirect()->route('portal.index');
    }

    private function adminDashboard()
    {
        $stats = [
            'total_kementerian' => Kementerian::count(),
            'total_departemen' => Departemen::count(),
            'total_users' => User::where('is_public', false)->count(),
            'total_projects' => Project::count(),
            'total_tasks' => Task::count(),
            'tasks_done' => Task::where('status', 'done')->count(),
            'aspirasi_pending' => Aspirasi::where('status', 'pending')->count(),
            'aspirasi_total' => Aspirasi::count(),
        ];

        $kementerian = Kementerian::withCount(['departemen'])
            ->with(['departemen' => fn($q) => $q->withCount('projects')])
            ->get();

        $recent_aspirasi = Aspirasi::with(['user', 'tags'])
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.admin', compact('stats', 'kementerian', 'recent_aspirasi'));
    }

    private function kementerianDashboard($user)
    {
        $kementerian = $user->kementerian;
        $departemen = Departemen::where('kementerian_id', $user->kementerian_id)
            ->withCount(['users', 'projects'])
            ->with(['projects' => fn($q) => $q->withCount('tasks')])
            ->get();

        $stats = [
            'total_departemen' => $departemen->count(),
            'total_anggota' => User::where('kementerian_id', $user->kementerian_id)->where('is_public', false)->count(),
            'total_projects' => Project::whereIn('departemen_id', $departemen->pluck('id'))->count(),
            'tasks_done' => Task::whereHas('project', fn($q) => $q->whereIn('departemen_id', $departemen->pluck('id')))->where('status', 'done')->count(),
        ];

        return view('dashboard.kementerian', compact('stats', 'departemen', 'kementerian'));
    }

    private function departemenDashboard($user)
    {
        $departemen = $user->departemen;
        $myTasks = Task::where('assignee_id', $user->id)
            ->with(['project'])
            ->whereIn('status', ['todo', 'in_progress', 'review'])
            ->orderBy('due_date')
            ->take(10)
            ->get();

        $stats = [
            'my_tasks' => Task::where('assignee_id', $user->id)->count(),
            'my_tasks_done' => Task::where('assignee_id', $user->id)->where('status', 'done')->count(),
            'my_tasks_overdue' => Task::where('assignee_id', $user->id)
                ->whereNotNull('due_date')
                ->where('due_date', '<', now())
                ->whereNotIn('status', ['done'])
                ->count(),
            'projects' => $departemen ? Project::where('departemen_id', $departemen->id)->count() : 0,
        ];

        return view('dashboard.departemen', compact('stats', 'myTasks', 'departemen'));
    }
}
