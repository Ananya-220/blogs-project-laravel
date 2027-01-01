<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;

class HomeController extends Controller
{
    public function index()
    {
        $posts = Post::with(['category', 'user'])
            ->where('status', 1)
            ->latest()
            ->take(3)
            ->get();

        $featuredPost = Post::with(['category', 'user'])
            ->where('status', 1)
            ->latest()
            ->first();

        $categories = Category::with([
            'posts' => function ($query) {
                $query->with(['category', 'user'])
                    ->where('status', 1)
                    ->latest()
                    ->take(3);
            }
        ])
            ->whereHas('posts', function ($query) {
                $query->where('status', 1);
            })
            ->get();

        return view('frontend.home', compact(
            'posts',
            'featuredPost',
            'categories'
        ));
    }
}
