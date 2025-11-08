<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = News::with('project')
            ->where('is_published', true);

        // Filter by category
        if ($request->has('category')) {
            $query->where('category', $request->category);
        }

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $news = $query->orderBy('published_at', 'desc')
            ->paginate($request->get('per_page', 10));

        return response()->json($news);
    }

    public function show(string $slug): JsonResponse
    {
        $news = News::with('project')
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $news->incrementViewCount();

        // Get related news
        $relatedNews = News::where('is_published', true)
            ->where('id', '!=', $news->id)
            ->where(function ($query) use ($news) {
                $query->where('category', $news->category)
                      ->orWhere('project_id', $news->project_id);
            })
            ->limit(3)
            ->get(['id', 'title', 'slug', 'excerpt', 'featured_image', 'published_at']);

        return response()->json([
            'news' => $news,
            'related' => $relatedNews,
        ]);
    }

    public function featured(): JsonResponse
    {
        $news = News::where('is_featured', true)
            ->where('is_published', true)
            ->orderBy('published_at', 'desc')
            ->limit(5)
            ->get();

        return response()->json($news);
    }
}
