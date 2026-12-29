<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use App\Models\AspirasiLike;
use App\Models\AspirasiMedia;
use App\Models\AspirasiReply;
use App\Models\AspirasiReplyLike;
use App\Models\AspirasiTag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;

class PortalController extends Controller
{
    public function index(Request $request)
    {
        $query = Aspirasi::with(['user', 'tags', 'media'])->withCount(['allReplies as replies_count']);

        if ($request->filled('q')) {
            $search = trim((string) $request->q);
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('body', 'like', "%{$search}%")
                    ->orWhereHas('tags', fn($tag) => $tag->where('tag_name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('tag')) {
            $query->whereHas('tags', fn($q) => $q->where('tag_name', $request->tag));
        }

        $sort = $request->get('sort', 'terbaru');
        if ($sort === 'terpopuler') {
            $query->orderByDesc('likes_count');
        } elseif ($sort === 'trending') {
            $query->orderByDesc('views_count');
        } elseif ($sort === 'belum_dibalas') {
            $query->doesntHave('allReplies')->whereNotIn('status', ['resolved', 'irrelevant'])->latest();
        } elseif ($sort === 'selesai') {
            $query->where('status', 'resolved')->latest();
        } else {
            $query->latest();
        }

        $aspirasi = $query->paginate(12);
        $popularTags = AspirasiTag::select('tag_name')->selectRaw('count(*) as count')
            ->groupBy('tag_name')->orderByDesc('count')->take(20)->get();

        $portalStats = [
            'total'     => Aspirasi::count(),
            'responded' => Aspirasi::whereHas('allReplies')->count(),
            'resolved'  => Aspirasi::where('status', 'resolved')->count(),
            'waiting'   => Aspirasi::whereDoesntHave('allReplies')->count(),
        ];

        return view('portal.index', compact('aspirasi', 'popularTags', 'sort', 'portalStats'));
    }

    public function show(Aspirasi $aspirasi)
    {
        $aspirasi->increment('views_count');
        $aspirasi->load(['user', 'tags', 'media', 'replies.user', 'replies.children.user']);

        $isLiked = false;
        if (Auth::check()) {
            $isLiked = AspirasiLike::where('aspirasi_id', $aspirasi->id)->where('user_id', Auth::id())->exists();
        }

        return view('portal.show', compact('aspirasi', 'isLiked'));
    }

    public function create()
    {
        $popularTags = AspirasiTag::select('tag_name')->selectRaw('count(*) as count')
            ->groupBy('tag_name')->orderByDesc('count')->take(20)->pluck('tag_name');
        return view('portal.create', compact('popularTags'));
    }

    public function store(Request $request)
    {
        $key = 'aspirasi-submit:' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()->withErrors(['rate_limit' => 'Terlalu banyak pengiriman. Coba lagi nanti.']);
        }
        RateLimiter::hit($key, 3600);

        $request->validate([
            'title'        => 'required|string|max:255',
            'body'         => 'required|string|min:20|max:10000',
            'tags'         => 'nullable|array|max:5',
            'tags.*'       => 'nullable|string|max:50',
            'is_anonymous' => 'nullable|boolean',
            'photos.*'     => 'nullable|image|max:5120|mimes:jpg,jpeg,png,webp',
        ]);

        $isAnonymous = $request->boolean('is_anonymous');
        $userId = null;
        $guestName = null;

        if (!$isAnonymous) {
            if (!Auth::check()) {
                session(['url.intended' => route('portal.create')]);
                return redirect()->route('login')->with('info', 'Login terlebih dahulu untuk mengirim aspirasi dengan nama.');
            }
            $userId = Auth::id();
        }

        $aspirasi = Aspirasi::create([
            'user_id' => $userId,
            'title' => $request->title,
            'body' => strip_tags($request->body, '<p><br><strong><em><ul><li><ol>'),
            'is_anonymous' => $isAnonymous,
            'guest_name' => $guestName,
        ]);

        // Tags (sent as tags[] array from the create form)
        if ($request->has('tags')) {
            $tags = array_slice(array_unique(array_filter(array_map('trim', (array) $request->tags))), 0, 5);
            foreach ($tags as $tag) {
                AspirasiTag::create(['aspirasi_id' => $aspirasi->id, 'tag_name' => ltrim($tag, '#')]);
            }
        }

        // Photos
        if ($request->hasFile('photos')) {
            foreach (array_slice($request->file('photos'), 0, 3) as $photo) {
                $path = $photo->store('aspirasi', 'public');
                AspirasiMedia::create(['aspirasi_id' => $aspirasi->id, 'file_path' => $path, 'file_type' => 'image']);
            }
        }

        return redirect()->route('portal.show', $aspirasi)->with('success', 'Aspirasi berhasil dikirim!');
    }

    public function like(Request $request, Aspirasi $aspirasi)
    {
        if (Auth::check()) {
            $existing = AspirasiLike::where('aspirasi_id', $aspirasi->id)->where('user_id', Auth::id())->first();
            if ($existing) {
                $existing->delete();
                $aspirasi->decrement('likes_count');
                return response()->json(['liked' => false, 'count' => $aspirasi->fresh()->likes_count]);
            }
            AspirasiLike::create(['aspirasi_id' => $aspirasi->id, 'user_id' => Auth::id()]);
        } else {
            $token = $request->input('guest_token');
            if (!$token) return response()->json(['error' => 'Token required'], 400);
            $existing = AspirasiLike::where('aspirasi_id', $aspirasi->id)->where('guest_token', $token)->first();
            if ($existing) {
                $existing->delete();
                $aspirasi->decrement('likes_count');
                return response()->json(['liked' => false, 'count' => $aspirasi->fresh()->likes_count]);
            }
            AspirasiLike::create(['aspirasi_id' => $aspirasi->id, 'guest_token' => $token]);
        }

        $aspirasi->increment('likes_count');
        return response()->json(['liked' => true, 'count' => $aspirasi->fresh()->likes_count]);
    }

    public function reply(Request $request, Aspirasi $aspirasi)
    {
        $key = 'aspirasi-reply:' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 10)) {
            return back()->withErrors(['rate_limit' => 'Terlalu banyak komentar.']);
        }
        RateLimiter::hit($key, 60);

        $request->validate([
            'body' => 'required|string|min:3|max:2000',
            'guest_name' => 'nullable|string|max:100',
            'parent_id' => 'nullable|exists:aspirasi_replies,id',
        ]);

        $isOfficial = Auth::check() && Auth::user()->hasAnyRole(['super_admin', 'admin']);

        AspirasiReply::create([
            'aspirasi_id' => $aspirasi->id,
            'user_id' => Auth::id(),
            'guest_name' => Auth::check() ? null : ($request->guest_name ?: 'Anonim'),
            'body' => strip_tags($request->body),
            'is_official' => $isOfficial,
            'parent_id' => $request->parent_id,
        ]);

        return redirect()->route('portal.show', $aspirasi)->with('success', 'Komentar berhasil dikirim!');
    }

    public function likeReply(Request $request, AspirasiReply $reply)
    {
        if (Auth::check()) {
            $existing = AspirasiReplyLike::where('reply_id', $reply->id)->where('user_id', Auth::id())->first();
            if ($existing) {
                $existing->delete();
                $reply->decrement('likes_count');
                return response()->json(['liked' => false, 'count' => $reply->fresh()->likes_count]);
            }
            AspirasiReplyLike::create(['reply_id' => $reply->id, 'user_id' => Auth::id()]);
        } else {
            $token = $request->input('guest_token');
            if (!$token) return response()->json(['error' => 'Token required'], 400);
            $existing = AspirasiReplyLike::where('reply_id', $reply->id)->where('guest_token', $token)->first();
            if ($existing) {
                $existing->delete();
                $reply->decrement('likes_count');
                return response()->json(['liked' => false, 'count' => $reply->fresh()->likes_count]);
            }
            AspirasiReplyLike::create(['reply_id' => $reply->id, 'guest_token' => $token]);
        }
        $reply->increment('likes_count');
        return response()->json(['liked' => true, 'count' => $reply->fresh()->likes_count]);
    }

    public function profile()
    {
        $user = Auth::user();
        $aspirasi = Aspirasi::where('user_id', $user->id)->with('tags', 'media')->withCount(['allReplies as replies_count'])->latest()->paginate(10);
        $myAspirasi = $aspirasi;

        return view('portal.profile', compact('user', 'aspirasi', 'myAspirasi'));
    }

    public function profileUpdate(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'name' => 'required|string|max:255',
            'avatar' => 'nullable|image|max:2048',
        ]);

        $data = ['name' => $request->name];
        if ($request->hasFile('avatar')) {
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $user->update($data);
        return redirect()->route('portal.profile')->with('success', 'Profil diperbarui!');
    }
}
