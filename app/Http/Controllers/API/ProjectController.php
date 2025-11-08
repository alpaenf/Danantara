<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        try {
            $query = Project::query()
                ->where('is_published', true);

            // Filter by status
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            // Filter by province
            if ($request->filled('province')) {
                $query->where('location_province', $request->province);
            }

            // Search
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
                });
            }

            // Sorting
            $sortBy = $request->get('sort_by', 'created_at');
            $sortOrder = $request->get('sort_order', 'desc');
            $query->orderBy($sortBy, $sortOrder);

            $projects = $query->paginate($request->get('per_page', 12));

            return response()->json($projects);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ], 500);
        }
    }

    public function show(string $slug): JsonResponse
    {
        $project = Project::with(['partners', 'investments', 'news'])
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $project->incrementViewCount();

        return response()->json($project);
    }

    public function map(): JsonResponse
    {
        $projects = Project::select('id', 'title', 'slug', 'location_province', 'location_city', 
                                    'latitude', 'longitude', 'investment_value', 'status', 'featured_image')
            ->where('is_published', true)
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get();

        return response()->json($projects);
    }

    public function featured(): JsonResponse
    {
        $projects = Project::where('is_featured', true)
            ->where('is_published', true)
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();

        return response()->json($projects);
    }
}
