<?php

namespace App\Http\Controllers;

use App\Http\Requests\InstagramPostRequest;
use App\Models\InstagramPost;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

class InstagramPostController extends Controller
{
    public function index(): View
    {
        $items = InstagramPost::query()->orderBy('urutan')->paginate(10);
        return view('dashboard.bem.instagram.index', compact('items'));
    }

    public function create(): View
    {
        return view('dashboard.bem.instagram.create');
    }

    public function store(InstagramPostRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['link_post'] = $this->normalizeInstagramUrl($data['link_post']) ?? $data['link_post'];
        $data['last_fetched_at'] = now();

        InstagramPost::create($data);

        return redirect()->route('dashboard.instagram-posts.index')->with('success', 'Post Instagram berhasil ditambahkan.');
    }

    public function edit(InstagramPost $instagram_post): View
    {
        return view('dashboard.bem.instagram.edit', ['item' => $instagram_post]);
    }

    public function update(InstagramPostRequest $request, InstagramPost $instagram_post): RedirectResponse
    {
        $data = $request->validated();
        $data['link_post'] = $this->normalizeInstagramUrl($data['link_post']) ?? $data['link_post'];
        $data['last_fetched_at'] = now();

        $instagram_post->update($data);

        return redirect()->route('dashboard.instagram-posts.index')->with('success', 'Post Instagram berhasil diperbarui.');
    }

    public function destroy(InstagramPost $instagram_post): RedirectResponse
    {
        $instagram_post->delete();

        return redirect()->route('dashboard.instagram-posts.index')->with('success', 'Post Instagram berhasil dihapus.');
    }

    public function checkCredentials(): JsonResponse
    {
        $appId = config('services.instagram.app_id');
        $appSecret = config('services.instagram.app_secret');
        
        $hasCredentials = !empty($appId) && !empty($appSecret);
        
        return response()->json([
            'has_credentials' => $hasCredentials,
            'message' => $hasCredentials 
                ? 'Instagram credentials tersedia' 
                : 'Instagram credentials belum diatur. Anda dapat manual input data atau setup di .env'
        ]);
    }

    public function fetchOpenGraph(Request $request): JsonResponse
    {
        $request->validate(['link_post' => 'required|url']);

        $url = trim((string) $request->link_post);
        
        // Normalisasi URL Instagram
        $normalizedUrl = $this->normalizeInstagramUrl($url) ?? $url;
        
        try {
            // Layer 1: Microlink API (paling reliable untuk Instagram)
            $microlinkUrl = 'https://api.microlink.io/?url=' . urlencode($normalizedUrl) . '&meta=true';
            
            $response = Http::timeout(15)->get($microlinkUrl);

            // Status bisa "success" atau "ok", dua-duanya valid
            if ($response->successful() && in_array($response->json('status'), ['success', 'ok'])) {
                $data = $response->json('data', []);
                
                $image = $data['image']['url'] ?? null;
                // Clean image URL: remove query params dan truncate to max 255 chars
                $image = $this->cleanThumbnailUrl($image);
                
                $title = $data['title'] ?? '';
                $description = $data['description'] ?? '';
                $author = $data['author'] ?? 'Instagram';
                
                if ($image || $title) {
                    return response()->json([
                        'normalized_url' => $normalizedUrl,
                        'thumbnail_url' => InstagramPost::fullSizeMediaUrl($normalizedUrl) ?? $image,
                        'caption' => $title,
                        'author_name' => $author,
                        'description' => $description,
                    ]);
                }
            }

            // Fallback ke HTML parsing (oEmbed Instagram blocked server requests)
            return $this->fetchOpenGraphFallback($normalizedUrl);

        } catch (\Exception $e) {
            \Log::error('Instagram Fetch Error', [
                'url' => $url,
                'error' => $e->getMessage()
            ]);
            return $this->fetchOpenGraphFallback($url);
        }
    }

    private function fetchOpenGraphFallback(string $url): JsonResponse
    {
        try {
            $response = Http::withHeaders([
                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
                'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
            ])->timeout(20)->get($url);

            if ($response->failed()) {
                return response()->json(['error' => 'Gagal mengakses link. Silakan input manual atau cek link Instagram valid & public.'], 422);
            }

            $html = $response->body();
            $metadata = $this->parseOpenGraphMetadataDom($html);

            if (empty($metadata['image']) && empty($metadata['title'])) {
                return response()->json([
                    'error' => 'Tidak bisa extract data otomatis. Silakan input: thumbnail URL dan caption manual.',
                    'fallback' => true
                ], 422);
            }

            return response()->json([
                'normalized_url' => $url,
                'thumbnail_url' => InstagramPost::fullSizeMediaUrl($url) ?? $this->cleanThumbnailUrl($metadata['image'] ?? null),
                'caption' => $metadata['title'] ?? '',
                'author_name' => $metadata['author'] ?? 'Instagram',
                'description' => $metadata['description'] ?? '',
            ]);

        } catch (\Exception $e) {
            \Log::warning('Instagram Parse Fallback Error', ['url' => $url, 'error' => $e->getMessage()]);
            return response()->json([
                'error' => 'Auto-fetch gagal. Input thumbnail URL dan caption manual.',
                'fallback' => true
            ], 422);
        }
    }


    private function parseOpenGraphMetadataDom(string $html): array
    {
        $metadata = [
            'image' => null,
            'title' => null,
            'description' => null,
            'author' => null,
        ];

        try {
            // Suppress DOM parsing warnings
            libxml_use_internal_errors(true);
            
            $dom = new \DOMDocument();
            @$dom->loadHTML('<?xml encoding="UTF-8">' . $html);
            
            $metaTags = $dom->getElementsByTagName('meta');
            
            // Parse meta tags
            foreach ($metaTags as $meta) {
                $property = $meta->getAttribute('property') ?: $meta->getAttribute('name');
                $content = $meta->getAttribute('content');
                
                if (!$content) continue;
                
                switch ($property) {
                    case 'og:image':
                    case 'twitter:image':
                        if (!$metadata['image']) {
                            $metadata['image'] = $content;
                        }
                        break;
                    case 'og:title':
                    case 'twitter:title':
                        if (!$metadata['title']) {
                            $metadata['title'] = html_entity_decode($content, ENT_QUOTES, 'UTF-8');
                        }
                        break;
                    case 'og:description':
                    case 'twitter:description':
                        if (!$metadata['description']) {
                            $metadata['description'] = html_entity_decode($content, ENT_QUOTES, 'UTF-8');
                        }
                        break;
                    case 'og:site_name':
                    case 'author':
                        if (!$metadata['author']) {
                            $metadata['author'] = html_entity_decode($content, ENT_QUOTES, 'UTF-8');
                        }
                        break;
                }
            }
            
            // Fallback: extract dari script JSON-LD atau nonce
            if (!$metadata['title']) {
                $metadata['title'] = $this->extractFromScriptTag($html, 'title');
            }
            if (!$metadata['image'] && !strpos($html, 'og:image')) {
                $metadata['image'] = $this->extractImageFromHtml($html);
            }

        } catch (\Exception $e) {
            \Log::warning('DOM Parse fallback', ['error' => $e->getMessage()]);
            // Fallback ke regex jika DOM parsing gagal
            return $this->parseOpenGraphMetadataRegex($html);
        }

        return $metadata;
    }

    private function parseOpenGraphMetadataRegex(string $html): array
    {
        $metadata = [
            'image' => null,
            'title' => null,
            'description' => null,
            'author' => null,
        ];

        // Extract og:image
        if (preg_match('/<meta\s+property=["\']og:image["\']\s+content=["\'](.*?)["\']/i', $html, $matches)) {
            $metadata['image'] = $matches[1];
        } elseif (preg_match('/<meta\s+property=["\']og:image["\']\s+content=["\']?(.*?)["\'\">\s]/i', $html, $matches)) {
            $metadata['image'] = $matches[1];
        }

        // Extract og:title
        if (preg_match('/<meta\s+property=["\']og:title["\']\s+content=["\'](.*?)["\']/i', $html, $matches)) {
            $metadata['title'] = html_entity_decode($matches[1]);
        } elseif (preg_match('/<meta\s+name=["\']title["\']\s+content=["\'](.*?)["\']/i', $html, $matches)) {
            $metadata['title'] = html_entity_decode($matches[1]);
        }

        // Extract og:description
        if (preg_match('/<meta\s+property=["\']og:description["\']\s+content=["\'](.*?)["\']/i', $html, $matches)) {
            $metadata['description'] = html_entity_decode($matches[1]);
        }

        // Extract author
        if (preg_match('/"owner":\s*\{\s*"username":\s*"([^"]+)"/', $html, $matches)) {
            $metadata['author'] = $matches[1];
        }

        return $metadata;
    }

    private function extractFromScriptTag(string $html, string $key): ?string
    {
        // Try to extract from next.js script data
        if (preg_match('/<script[^>]*>window\.__INITIAL_STATE__\s*=\s*({.*?"' . preg_quote($key) . '".*?})/is', $html, $matches)) {
            $jsonStr = $matches[1];
            if (preg_match('/"' . $key . '"\s*:\s*"([^"]*)"/', $jsonStr, $m)) {
                return html_entity_decode($m[1]);
            }
        }
        return null;
    }

    private function extractImageFromHtml(string $html): ?string
    {
        // Try img tag sebagai fallback
        if (preg_match('/<img[^>]*src=["\']([^"\']+)["\'][^>]*>/i', $html, $matches)) {
            $imgUrl = $matches[1];
            if (strpos($imgUrl, 'http') === 0 || strpos($imgUrl, '/') === 0) {
                return $imgUrl;
            }
        }
        return null;
    }

    private function cleanThumbnailUrl(?string $url): ?string
    {
        if (!$url) {
            return null;
        }

        // Keep Instagram CDN URLs as-is
        // They will display correctly in browsers with proper referer headers
        return $url;
    }




    public function fetchOembed(Request $request): JsonResponse
    {
        $request->validate(['link_post' => 'required|url']);

        $normalizedUrl = $this->normalizeInstagramUrl((string) $request->link_post);
        if (!$normalizedUrl) {
            return response()->json(['error' => 'Format link Instagram tidak didukung. Gunakan link post/reel publik.'], 422);
        }

        $token = config('services.instagram.app_id') . '|' . config('services.instagram.app_secret');

        if (!$token || str_starts_with($token, '|')) {
            // Fallback ke Microlink kalau credentials tidak tersedia
            return $this->fallbackToMicrolink($normalizedUrl);
        }

        $url = 'https://graph.facebook.com/v18.0/instagram_oembed?' . http_build_query([
            'url' => $normalizedUrl,
            'access_token' => $token,
            'fields' => 'thumbnail_url,title,author_name,html',
            'omitscript' => true,
        ]);

        $response = Http::timeout(10)->get($url);

        if ($response->failed()) {
            // Fallback ke Microlink kalau Graph API gagal
            return $this->fallbackToMicrolink($normalizedUrl);
        }

        $data = $response->json();

        return response()->json([
            'normalized_url' => $normalizedUrl,
            'thumbnail_url' => InstagramPost::fullSizeMediaUrl($normalizedUrl) ?? ($data['thumbnail_url'] ?? null),
            'caption' => $data['title'] ?? '',
            'author_name' => $data['author_name'] ?? '',
            'oembed_html' => $data['html'] ?? '',
        ]);
    }

    private function fallbackToMicrolink(string $normalizedUrl): JsonResponse
    {
        try {
            $microlinkUrl = 'https://api.microlink.io/?url=' . urlencode($normalizedUrl) . '&meta=true';
            
            $response = Http::timeout(15)->get($microlinkUrl);

            if ($response->successful() && in_array($response->json('status'), ['success', 'ok'])) {
                $data = $response->json('data', []);
                
                $image = $data['image']['url'] ?? null;
                $title = $data['title'] ?? '';
                $description = $data['description'] ?? '';
                $author = $data['author'] ?? 'Instagram';
                
                return response()->json([
                    'normalized_url' => $normalizedUrl,
                    'thumbnail_url' => InstagramPost::fullSizeMediaUrl($normalizedUrl) ?? $image,
                    'caption' => $title,
                    'author_name' => $author,
                    'description' => $description,
                ]);
            }
        } catch (\Exception $e) {
            // Silent fail - will return error below
        }

        return response()->json(['error' => 'Gagal fetch data Instagram. Silakan input manual atau setup Instagram App di .env'], 422);
    }

    private function normalizeInstagramUrl(string $url): ?string
    {
        $trimmed = trim($url);

        if (!preg_match('#^https?://(www\.)?instagram\.com/(p|reel)/([A-Za-z0-9_-]+)#i', $trimmed, $matches)) {
            return null;
        }

        $type = strtolower($matches[2]);
        $code = $matches[3];

        return "https://www.instagram.com/{$type}/{$code}/";
    }
}
