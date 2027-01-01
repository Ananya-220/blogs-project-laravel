<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $posts = Post::with(['user', 'category'])
            ->where('status', 1)
            ->whereHas('category', fn($query) => $query->where('status', 1))
            ->when($request->search, function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where('title', 'like', '%' . $request->search . '%')
                        ->orWhere('description', 'like', '%' . $request->search . '%')
                        ->orWhereHas('category', function ($category) use ($request) {
                            $category->where('name', 'like', '%' . $request->search . '%');
                        });
                });
            })
            ->when($request->category, function ($query) use ($request) {
                $query->where('category_id', $request->category);
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $categories = Category::where('status', 1)
            ->whereHas('posts', fn($query) => $query->where('status', 1))
            ->withCount(['posts' => fn($query) => $query->where('status', 1)])
            ->orderBy('name')
            ->get();

        return view('frontend.posts', compact('posts', 'categories'));
    }

    public function show(Post $post)
    {
        abort_unless($post->status && $post->category?->status, 404);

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
