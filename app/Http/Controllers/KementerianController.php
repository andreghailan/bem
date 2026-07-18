<?php

namespace App\Http\Controllers;

use App\Models\Departemen;
use App\Models\Kementerian;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class KementerianController extends Controller
{
    public function index()
    {
        $kementerian = Kementerian::withCount('departemen')->latest()->paginate(15);
        return view('dashboard.kementerian.index', compact('kementerian'));
    }

    public function create()
    {
        return view('dashboard.kementerian.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'logo' => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['name', 'description']);
        $data['slug'] = Str::slug($request->name);

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $kementerian = Kementerian::create($data);

        // Create kementerian account
        $email = Str::slug($request->name) . '@gov.id';
        $kemUser = User::create([
            'name' => $request->name,
            'email' => $email,
            'password' => Hash::make('password123'),
            'kementerian_id' => $kementerian->id,
        ]);
        $kemUser->assignRole('kementerian');

        return redirect()->route('dashboard.kementerian.index')->with('success', 'Kementerian berhasil ditambahkan.');
    }

    public function show(Kementerian $kementerian)
    {
        $departemen = Departemen::where('kementerian_id', $kementerian->id)
            ->withCount(['users', 'projects'])
            ->get();
        return view('dashboard.kementerian.show', compact('kementerian', 'departemen'));
    }

    public function edit(Kementerian $kementerian)
    {
        return view('dashboard.kementerian.edit', compact('kementerian'));
    }

    public function update(Request $request, Kementerian $kementerian)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'logo' => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['name', 'description']);
        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $kementerian->update($data);
        return redirect()->route('dashboard.kementerian.index')->with('success', 'Kementerian berhasil diperbarui.');
    }

    public function destroy(Kementerian $kementerian)
    {
        $kementerian->delete();
        return redirect()->route('dashboard.kementerian.index')->with('success', 'Kementerian berhasil dihapus.');
    }
}
