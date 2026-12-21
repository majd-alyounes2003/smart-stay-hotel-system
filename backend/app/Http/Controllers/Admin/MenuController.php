<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MenuCategory;
use App\Models\MenuItem;
use Illuminate\Http\Request;

// إدارة المنيو لمدير المطعم
class MenuController extends Controller
{
    public function index()
    {
        $categories = MenuCategory::with('items')->orderBy('sort')->get();
        return view('admin.menu', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'menu_category_id' => ['required', 'exists:menu_categories,id'],
            'name'             => ['required', 'string', 'max:100'],
            'description'      => ['nullable', 'string'],
            'price'            => ['required', 'numeric', 'min:0'],
            'allergens'        => ['nullable', 'string', 'max:255'],
            'image_url'        => ['nullable', 'url'],
        ]);
        MenuItem::create($data);
        return back()->with('success', 'انضاف الطبق.');
    }

    // إخفاء أو إظهار طبق (مثلاً إذا خلصت مكوناتو)
    public function toggle(MenuItem $item)
    {
        $item->update(['is_available' => ! $item->is_available]);
        return back()->with('success', $item->is_available ? 'رجع الطبق للمنيو.' : 'انخفى الطبق من المنيو.');
    }
}
