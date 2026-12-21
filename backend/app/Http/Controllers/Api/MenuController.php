<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MenuCategory;

class MenuController extends Controller
{
    public function index()
    {
        return response()->json(
            MenuCategory::with(['items' => fn ($q) => $q->where('is_available', true)])
                ->orderBy('sort')->get()
        );
    }
}
