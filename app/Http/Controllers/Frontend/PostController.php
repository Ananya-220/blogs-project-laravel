<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Post;

class PostController extends Controller
{
    public function show(Post $post)
    {
        $post->load([
            'user',
            'category',
            'comments' => function ($query) {
                $query->where('status', 'approved')
                    ->with('user');
            }
        ]);

        return view('frontend.post-details', compact('post'));
    }
}
