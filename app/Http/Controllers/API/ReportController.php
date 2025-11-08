<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ReportController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Report::where('is_published', true);

        // Filter by type
        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        // Filter by year
        if ($request->has('year')) {
            $query->where('year', $request->year);
        }

        $reports = $query->orderBy('year', 'desc')
            ->orderBy('quarter', 'desc')
            ->paginate($request->get('per_page', 12));

        return response()->json($reports);
    }

    public function show(string $slug): JsonResponse
    {
        $report = Report::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        return response()->json($report);
    }

    public function download(string $slug)
    {
        $report = Report::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        if (!$report->file_path || !Storage::exists($report->file_path)) {
            return response()->json(['message' => 'File not found'], 404);
        }

        $report->incrementDownloadCount();

        return Storage::download($report->file_path, $report->file_name ?? 'report.pdf');
    }

    public function years(): JsonResponse
    {
        $years = Report::where('is_published', true)
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year');

        return response()->json($years);
    }
}
