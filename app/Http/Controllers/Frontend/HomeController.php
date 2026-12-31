<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Post;

class HomeController extends Controller
{
    public function index()
    {
        $posts = Post::with(['category', 'user'])
            ->where('status', 1)
            ->latest()
            ->take(6)
            ->get();

        $featuredPost = Post::with(['category', 'user'])
            ->where('status', 1)
            ->latest()
            ->first();

        return view('frontend.home', compact('posts', 'featuredPost'));
    }
}
