<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use App\Models\AspirasiTag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAspirasiController extends Controller
{
    public function index(Request $request)
    {
        $query = Aspirasi::with(['user', 'tags'])->withCount(['allReplies as replies_count']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('tag')) {
            $query->whereHas('tags', fn($q) => $q->where('tag_name', $request->tag));
        }
        if ($request->boolean('no_reply')) {
            $query->whereDoesntHave('allReplies');
        }
        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }

        $aspirasi = $query->latest()->paginate(20);
        $tags = AspirasiTag::select('tag_name')->selectRaw('count(*) as count')
            ->groupBy('tag_name')->orderByDesc('count')->take(30)->get();
        $stats = [
            'total' => Aspirasi::count(),
            'pending' => Aspirasi::where('status', 'pending')->count(),
            'in_progress' => Aspirasi::where('status', 'in_progress')->count(),
            'resolved' => Aspirasi::where('status', 'resolved')->count(),
        ];

        return view('dashboard.aspirasi.index', compact('aspirasi', 'tags', 'stats'));
    }

    public function show(Aspirasi $aspirasi)
    {
        $aspirasi->load(['user', 'tags', 'media', 'allReplies.user']);
        return view('dashboard.aspirasi.show', compact('aspirasi'));
    }

    public function reply(Request $request, Aspirasi $aspirasi)
    {
        $request->validate(['body' => 'required|string|min:3|max:5000']);

        \App\Models\AspirasiReply::create([
            'aspirasi_id' => $aspirasi->id,
            'user_id' => Auth::id(),
            'body' => strip_tags($request->body),
            'is_official' => true,
        ]);

        if ($aspirasi->status === 'pending') {
            $aspirasi->update(['status' => 'in_progress']);
        }

        return redirect()->route('dashboard.aspirasi.show', $aspirasi)->with('success', 'Balasan berhasil dikirim.');
    }

    public function updateStatus(Request $request, Aspirasi $aspirasi)
    {
        $request->validate(['status' => 'required|in:pending,in_progress,resolved,irrelevant']);
        $aspirasi->update(['status' => $request->status]);
        return redirect()->back()->with('success', 'Status berhasil diperbarui.');
    }

    public function export(Request $request)
    {
        $query = Aspirasi::with(['user', 'tags'])->withCount(['allReplies as replies_count']);
        if ($request->filled('status')) $query->where('status', $request->status);

        $aspirasi = $query->latest()->get();

        $headers = ['Content-Type' => 'text/csv; charset=UTF-8'];
        $callback = function () use ($aspirasi) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF)); // BOM UTF-8
            fputcsv($file, ['ID', 'Judul', 'Pengirim', 'Status', 'Tags', 'Jumlah Komentar', 'Tanggal']);
            foreach ($aspirasi as $item) {
                fputcsv($file, [
                    $item->id,
                    $item->title,
                    $item->display_name,
                    $item->status_label,
                    $item->tags->pluck('tag_name')->join(', '),
                    $item->replies_count,
                    $item->created_at->format('d/m/Y H:i'),
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers + ['Content-Disposition' => 'attachment; filename="aspirasi_export.csv"']);
    }
}
