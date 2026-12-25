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
        $categories = MenuCategory::with(['items' => fn ($q) => $q->orderBy('id')])->orderBy('sort')->get();
        return view('admin.menu', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'menu_category_id' => ['required', 'exists:menu_categories,id'],
            'name'             => ['required', 'string', 'max:100'],
            'name_en'          => ['nullable', 'string', 'max:100'],
            'name_fa'          => ['nullable', 'string', 'max:100'],
            'description'      => ['nullable', 'string', 'max:500'],
            'description_en'   => ['nullable', 'string', 'max:500'],
            'description_fa'   => ['nullable', 'string', 'max:500'],
            'price'            => ['required', 'numeric', 'min:0', 'max:100000'],
            'allergens'        => ['nullable', 'string', 'max:255'],
            'image_url'        => ['nullable', 'url:http,https', 'max:500'],
            'is_featured'      => ['nullable', 'boolean'],
        ]);

        // الاسم والوصف الأساسيين بالعربي، والإنكليزي والفارسي بعمود الترجمات
        $translations = [];
        foreach (['en', 'fa'] as $locale) {
            foreach (['name', 'description'] as $field) {
                if (filled($data["{$field}_{$locale}"] ?? null)) {
                    $translations[$locale][$field] = $data["{$field}_{$locale}"];
                }
            }
        }

        MenuItem::create([
            'menu_category_id' => $data['menu_category_id'],
            'name'             => $data['name'],
            'description'      => $data['description'] ?? null,
            'translations'     => $translations ?: null,
            'price'            => $data['price'],
            'allergens'        => $data['allergens'] ?? null,
            'image_url'        => $data['image_url'] ?? null,
            'is_featured'      => $request->boolean('is_featured'),
        ]);

        return back()->with('success', ['msg.dish_added']);
    }

    // إخفاء أو إظهار طبق (مثلاً إذا خلصت مكوناتو)
    public function toggle(MenuItem $item)
    {
        $item->update(['is_available' => ! $item->is_available]);
        return back()->with('success', [$item->is_available ? 'msg.dish_shown' : 'msg.dish_hidden']);
    }

    // طبق مميّز: بيظهر بالصفحة الرئيسية وصفحة المطعم
    public function feature(MenuItem $item)
    {
        $item->update(['is_featured' => ! $item->is_featured]);
        return back()->with('success', [$item->is_featured ? 'msg.dish_featured' : 'msg.dish_unfeatured']);
    }
}
