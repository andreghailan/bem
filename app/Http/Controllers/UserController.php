<?php

namespace App\Http\Controllers;

use App\Models\Departemen;
use App\Models\Kementerian;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = User::with(['kementerian', 'departemen'])->whereNot('id', $user->id);

        if ($user->hasRole('kementerian')) {
            $query->where('kementerian_id', $user->kementerian_id)->where('is_public', false);
        } elseif ($request->filled('kementerian_id')) {
            $query->where('kementerian_id', $request->kementerian_id);
        }

        if ($request->filled('role')) {
            $query->role($request->role);
        }

        $users = $query->where('is_public', false)->latest()->paginate(20);
        $kementerian = Kementerian::orderBy('name')->get();
        $roles = Role::whereNotIn('name', ['public'])->get();

        return view('dashboard.users.index', compact('users', 'kementerian', 'roles'));
    }

    public function create()
    {
        $roles = Role::whereNotIn('name', ['public'])->get();
        $kementerian = Kementerian::orderBy('name')->get();
        $departemen = Departemen::orderBy('name')->get();
        return view('dashboard.users.create', compact('roles', 'kementerian', 'departemen'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
            'role' => 'required|exists:roles,name',
            'kementerian_id' => 'nullable|exists:kementerian,id',
            'departemen_id' => 'nullable|exists:departemen,id',
        ]);

        // Check departemen member limit
        if ($request->departemen_id && $request->role === 'departemen') {
            $dep = Departemen::find($request->departemen_id);
            $currentMembers = User::where('departemen_id', $dep->id)->role('departemen')->count();
            if ($currentMembers >= $dep->max_members) {
                return back()->withErrors(['departemen_id' => "Departemen sudah mencapai batas maksimal {$dep->max_members} anggota."])->withInput();
            }
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'kementerian_id' => $request->kementerian_id,
            'departemen_id' => $request->departemen_id,
        ]);

        $user->assignRole($request->role);
        return redirect()->route('dashboard.users.index')->with('success', 'User berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        $roles = Role::whereNotIn('name', ['public'])->get();
        $kementerian = Kementerian::orderBy('name')->get();
        $departemen = Departemen::orderBy('name')->get();
        return view('dashboard.users.edit', compact('user', 'roles', 'kementerian', 'departemen'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|exists:roles,name',
            'kementerian_id' => 'nullable|exists:kementerian,id',
            'departemen_id' => 'nullable|exists:departemen,id',
            'password' => 'nullable|min:8|confirmed',
        ]);

        $data = $request->only(['name', 'email', 'kementerian_id', 'departemen_id']);
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);
        $user->syncRoles([$request->role]);

        return redirect()->route('dashboard.users.index')->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('dashboard.users.index')->with('success', 'User berhasil dihapus.');
    }
}
