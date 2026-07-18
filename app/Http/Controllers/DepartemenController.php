<?php

namespace App\Http\Controllers;

use App\Models\Departemen;
use App\Models\Kementerian;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DepartemenController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Departemen::with('kementerian')->withCount(['users', 'projects']);

        if ($user->hasRole('kementerian')) {
            $query->where('kementerian_id', $user->kementerian_id);
        } elseif ($request->filled('kementerian_id')) {
            $query->where('kementerian_id', $request->kementerian_id);
        }

        $departemen = $query->latest()->paginate(15);
        $kementerian = Kementerian::orderBy('name')->get();
        return view('dashboard.departemen.index', compact('departemen', 'kementerian'));
    }

    public function create()
    {
        $kementerian = Kementerian::orderBy('name')->get();
        return view('dashboard.departemen.create', compact('kementerian'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kementerian_id' => 'required|exists:kementerian,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'max_members' => 'nullable|integer|min:1|max:20',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = $request->only(['kementerian_id', 'name', 'description', 'max_members']);
        $data['slug'] = Str::slug($request->name . '-' . $request->kementerian_id);
        $data['max_members'] = $request->max_members ?? 5;

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('bem/departemen', 'public');
        }

        Departemen::create($data);
        return redirect()->route('dashboard.departemen.index')->with('success', 'Departemen berhasil ditambahkan.');
    }

    public function show(Departemen $departemen)
    {
        $this->authorizeAccess($departemen);
        $departemen->load(['users', 'projects.tasks']);
        return view('dashboard.departemen.show', compact('departemen'));
    }

    public function edit(Departemen $departemen)
    {
        $kementerian = Kementerian::orderBy('name')->get();
        return view('dashboard.departemen.edit', compact('departemen', 'kementerian'));
    }

    public function update(Request $request, Departemen $departemen)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'max_members' => 'nullable|integer|min:1|max:20',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = $request->only(['name', 'description', 'max_members']);

        if ($request->hasFile('foto')) {
            if ($departemen->foto) {
                Storage::disk('public')->delete($departemen->foto);
            }
            $data['foto'] = $request->file('foto')->store('bem/departemen', 'public');
        }

        $departemen->update($data);
        return redirect()->route('dashboard.departemen.index')->with('success', 'Departemen berhasil diperbarui.');
    }

    public function destroy(Departemen $departemen)
    {
        if ($departemen->foto) {
            Storage::disk('public')->delete($departemen->foto);
        }
        $departemen->delete();
        return redirect()->route('dashboard.departemen.index')->with('success', 'Departemen berhasil dihapus.');
    }

    private function authorizeAccess(Departemen $departemen): void
    {
        $user = Auth::user();
        if ($user->hasRole('kementerian') && $departemen->kementerian_id !== $user->kementerian_id) {
            abort(403);
        }
        if ($user->hasRole('departemen') && $departemen->id !== $user->departemen_id) {
            abort(403);
        }
    }
}
