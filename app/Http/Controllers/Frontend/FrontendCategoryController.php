<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;

class FrontendCategoryController extends Controller
{
    public function index()
    {
        $categories = Category::where('status', 1)
            ->whereHas('posts', fn($query) => $query->published())
            ->withCount(['posts' => fn($query) => $query->published()])
            ->get();

        return view('frontend.categories', compact('categories'));
    }
}
