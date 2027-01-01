<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;

class HomeController extends Controller
{
    public function index()
    {
        // Published posts from active categories
        $visible = fn($query) => $query->published()
            ->whereHas('category', fn($category) => $category->active());

        $posts = Post::with(['category', 'user'])
            ->where($visible)
            ->latest()
            ->take(3)
            ->get();

        $featuredPost = $posts->first();

        $categories = Category::active()
            ->whereHas('posts', fn($query) => $query->published())
            ->with([
                'posts' => fn($query) => $query->published()
                    ->with(['category', 'user'])
                    ->latest()
                    ->take(3),
            ])
            ->get();

        return view('frontend.home', compact('posts', 'featuredPost', 'categories'));
    }
}
