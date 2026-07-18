<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Sprint;
use Illuminate\Http\Request;

class SprintController extends Controller
{
    public function store(Request $request, Project $project)
    {
        $data = $request->validate([
            'name'       => 'required|string|max:255',
            'goal'       => 'nullable|string',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
        ]);

        $project->sprints()->create($data);

        return back()->with('success', 'Sprint berhasil ditambahkan.');
    }

    public function update(Request $request, Project $project, Sprint $sprint)
    {
        $data = $request->validate([
            'name'       => 'required|string|max:255',
            'goal'       => 'nullable|string',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
            'status'     => 'required|in:planned,active,completed',
        ]);

        $sprint->update($data);

        return back()->with('success', 'Sprint berhasil diperbarui.');
    }

    public function destroy(Project $project, Sprint $sprint)
    {
        $sprint->delete();

        return back()->with('success', 'Sprint dihapus.');
    }
}
