<?php

namespace App\Http\Controllers;

use App\Http\Requests\LpjReportRequest;
use App\Models\Departemen;
use App\Models\LpjReport;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LpjReportController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $query = $this->visibleQuery($user)->with(['uploader', 'kementerian', 'departemen', 'reviewer']);

        if ($request->filled('q')) {
            $search = trim((string) $request->q);
            $query->where(function (Builder $q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('keterangan', 'like', "%{$search}%");
            });
        }

        if ($request->filled('sumber') && in_array($request->sumber, ['departemen', 'kementerian', 'admin'], true)) {
            $query->where('uploader_role', $request->sumber);
        }

        if ($request->filled('status') && in_array($request->status, ['pending', 'review', 'approved', 'rejected'], true)) {
            $query->where('status', $request->status);
        }

        $reports = $query->latest()->paginate(10)->withQueryString();

        return view('dashboard.lpj.index', compact('reports'));
    }

    public function create(): View
    {
        return view('dashboard.lpj.create');
    }

    public function store(LpjReportRequest $request): RedirectResponse
    {
        $user = Auth::user();

        $role = 'admin';
        $kementerianId = null;
        $departemenId = null;

        if ($user->hasRole('departemen')) {
            $role = 'departemen';
            $departemenId = $user->departemen_id;

            if (!$departemenId) {
                return back()->withErrors(['file_lpj' => 'Akun departemen belum terhubung ke data departemen.'])->withInput();
            }

            $kementerianId = $user->kementerian_id;
            if (!$kementerianId) {
                $kementerianId = Departemen::query()->whereKey($departemenId)->value('kementerian_id');
            }
        } elseif ($user->hasRole('kementerian')) {
            $role = 'kementerian';
            $kementerianId = $user->kementerian_id;
        }

        $path = $request->file('file_lpj')->store('lpj', 'public');

        $lpj = LpjReport::create([
            'judul' => $request->judul,
            'keterangan' => $request->keterangan,
            'file_path' => $path,
            'uploaded_by' => $user->id,
            'uploader_role' => $role,
            'kementerian_id' => $kementerianId,
            'departemen_id' => $departemenId,
            'status' => 'pending',
        ]);

        return redirect()->route('dashboard.lpj.index')->with('success', 'LPJ berhasil diupload.');
    }

    public function show(LpjReport $lpj): View
    {
        if (!$this->canView($lpj, Auth::user())) {
            abort(403);
        }

        $lpj->load(['uploader', 'kementerian', 'departemen']);

        return view('dashboard.lpj.show', compact('lpj'));
    }

    public function download(LpjReport $lpj): StreamedResponse
    {
        if (!$this->canView($lpj, Auth::user())) {
            abort(403);
        }

        if (!Storage::disk('public')->exists($lpj->file_path)) {
            abort(404, 'File LPJ tidak ditemukan.');
        }

        $ext = pathinfo($lpj->file_path, PATHINFO_EXTENSION);
        $filename = 'LPJ-' . preg_replace('/[^A-Za-z0-9\-]/', '-', $lpj->judul) . '.' . $ext;

        return Storage::disk('public')->download($lpj->file_path, $filename);
    }

    public function updateStatus(Request $request, LpjReport $lpj): RedirectResponse
    {
        $user = $request->user();
        if (!$user->isAdminLevel()) {
            abort(403);
        }

        $validated = $request->validate([
            'status' => 'required|in:pending,review,approved,rejected',
        ]);

        $lpj->update([
            'status' => $validated['status'],
            'reviewed_by' => $user->id,
            'reviewed_at' => Carbon::now(),
        ]);

        return back()->with('success', 'Status LPJ berhasil diperbarui.');
    }

    public function destroy(LpjReport $lpj): RedirectResponse
    {
        $user = Auth::user();

        if (!$user->isAdminLevel() && $lpj->uploaded_by !== $user->id) {
            abort(403);
        }

        Storage::disk('public')->delete($lpj->file_path);
        $lpj->delete();

        return redirect()->route('dashboard.lpj.index')->with('success', 'LPJ berhasil dihapus.');
    }

    private function visibleQuery($user): Builder
    {
        $query = LpjReport::query();

        if ($user->isAdminLevel()) {
            return $query;
        }

        if ($user->hasRole('kementerian')) {
            return $query
                ->where('uploader_role', 'departemen')
                ->where('kementerian_id', $user->kementerian_id);
        }

        if ($user->hasRole('departemen')) {
            return $query->where('uploaded_by', $user->id);
        }

        return $query->whereRaw('1 = 0');
    }

    private function canView(LpjReport $report, $user): bool
    {
        if ($user->isAdminLevel()) {
            return true;
        }

        if ($user->hasRole('kementerian')) {
            return $report->uploader_role === 'departemen'
                && (int) $report->kementerian_id === (int) $user->kementerian_id;
        }

        if ($user->hasRole('departemen')) {
            return (int) $report->uploaded_by === (int) $user->id;
        }

        return false;
    }
}
