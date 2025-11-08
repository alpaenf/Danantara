<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Partner;
use Illuminate\Http\JsonResponse;

class PartnerController extends Controller
{
    public function index(): JsonResponse
    {
        $partners = Partner::where('is_active', true)
            ->orderBy('display_order')
            ->orderBy('name')
            ->get();

        return response()->json($partners);
    }

    public function byType(string $type): JsonResponse
    {
        $partners = Partner::where('is_active', true)
            ->where('type', $type)
            ->orderBy('display_order')
            ->orderBy('name')
            ->get();

        return response()->json($partners);
    }
}
