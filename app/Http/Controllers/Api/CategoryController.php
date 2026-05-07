<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::where('active', true)
            ->orderBy('sort_order')
            ->get();

        return response()->json($categories);
    }

    public function services($slug)
    {
        $category = \App\Models\Category::with(['services' => function ($query) {
            $query->where('active', true)
                ->orderBy('sort_order');
        }])
        ->where('slug', $slug)
        ->where('active', true)
        ->firstOrFail();

        return response()->json([
            'slug' => $category->slug,
            'name' => $category->name,
            'icon' => $category->icon,
            'description' => $category->description,
            'services' => $category->services->map(function ($service) {
                return [
                    'name' => $service->name,
                    'slug' => $service->slug,
                ];
            }),
        ]);
    }

    public function withServices()
    {
        $categories = \App\Models\Category::with([
            'services' => function ($query) {
                $query->where('active', true)
                    ->orderBy('sort_order');
            }
        ])
        ->where('active', true)
        ->orderBy('sort_order')
        ->get();

        return response()->json(
            $categories->map(function ($cat) {
                return [
                    'slug' => $cat->slug,
                    'name' => $cat->name,
                    'icon' => $cat->icon,
                    'description' => $cat->description,
                    'services' => $cat->services->map(fn ($s) => [
                        'name' => $s->name,
                        'slug' => $s->slug,
                    ]),
                ];
            })
        );
    }
}