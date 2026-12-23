<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Services\RecommendationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RasaMatchController extends Controller
{
    public function search(Request $request, RecommendationService $service): JsonResponse
    {
        $data = $request->validate([
            'budget' => ['required', 'integer', 'between:1000,10000000'],
            'category' => ['nullable', 'string', 'max:100', Rule::in(Category::pluck('name')->all())],
            'spice' => ['nullable', Rule::in(['none', 'mild', 'medium', 'hot'])],
        ]);

        return response()->json($service->recommend($data['budget'], $data['category'] ?? null, $data['spice'] ?? null));
    }
}
