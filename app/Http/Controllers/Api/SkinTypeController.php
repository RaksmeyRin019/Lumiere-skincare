<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SkinType;
use Symfony\Component\HttpFoundation\JsonResponse;

class SkinTypeController extends Controller
{
    public function index(): JsonResponse
    {
        $skinTypes = SkinType::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Skin types retrieved successfully.',
            'data' => $skinTypes,
        ], 200);
    }
}
