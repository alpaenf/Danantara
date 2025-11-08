<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Investment;
use App\Models\News;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(): JsonResponse
    {
        // Calculate total investment from all projects
        $totalInvestment = Project::where('is_published', true)->sum('investment_value');
        
        $totalProjects = Project::where('is_published', true)->count();
        
        $activeProjects = Project::where('status', 'active')
            ->where('is_published', true)
            ->count();
            
        $completedProjects = Project::where('status', 'completed')
            ->where('is_published', true)
            ->count();
            
        $planningProjects = Project::where('status', 'planning')
            ->where('is_published', true)
            ->count();
            
        $suspendedProjects = Project::where('status', 'suspended')
            ->where('is_published', true)
            ->count();

        // Projects by status for charts
        $projectsByStatus = Project::select('status', DB::raw('COUNT(*) as count'))
            ->where('is_published', true)
            ->groupBy('status')
            ->get()
            ->map(function ($item) {
                return [
                    'status' => $item->status,
                    'count' => $item->count,
                ];
            });

        // Projects by province
        $projectsByProvince = Project::select('location_province', DB::raw('COUNT(*) as count'), 
                                              DB::raw('SUM(investment_value) as total_investment'))
            ->where('is_published', true)
            ->whereNotNull('location_province')
            ->groupBy('location_province')
            ->get();

        // Recent projects
        $recentProjects = Project::where('is_published', true)
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get(['id', 'title', 'slug', 'description', 'location_city', 'investment_value', 'status', 'featured_image', 'created_at'])
            ->map(function ($project) {
                return [
                    'id' => $project->id,
                    'name' => $project->title,
                    'slug' => $project->slug,
                    'description' => $project->description,
                    'location' => $project->location_city,
                    'investment_value' => $project->investment_value,
                    'status' => $project->status,
                    'image' => $project->featured_image,
                    'created_at' => $project->created_at,
                ];
            });

        // Latest news
        $latestNews = News::where('is_published', true)
            ->orderBy('published_at', 'desc')
            ->limit(6)
            ->get(['id', 'title', 'slug', 'excerpt', 'category', 'featured_image', 'published_at']);

        return response()->json([
            'stats' => [
                'total_investment' => $totalInvestment,
                'total_projects' => $totalProjects,
                'active_projects' => $activeProjects,
                'completed_projects' => $completedProjects,
                'planning_projects' => $planningProjects,
                'suspended_projects' => $suspendedProjects,
            ],
            'charts' => [
                'projects_by_status' => $projectsByStatus,
                'projects_by_province' => $projectsByProvince,
            ],
            'recent_projects' => $recentProjects,
            'latest_news' => $latestNews,
        ]);
    }

    private function getProjectStatusLabel(string $status): string
    {
        return match ($status) {
            'planning' => 'Perencanaan',
            'active' => 'Aktif',
            'completed' => 'Selesai',
            'suspended' => 'Ditangguhkan',
            default => $status,
        };
    }
}
