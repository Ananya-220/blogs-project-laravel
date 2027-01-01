<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\DataTables\PostDataTable;
use Illuminate\Support\Facades\Storage;

class PostsController extends Controller
{
    // Posts table
    public function index(PostDataTable $dataTable)
    {
        $categories = Category::active()->get();

        return $dataTable->render('admin.posts.index-page', compact('categories'));
    }

    // Save a new post
    public function store(Request $request)
    {
        $validated = $this->validatePost($request);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('posts', 'public');
        }

        $validated['user_id'] = Auth::id();

        Post::create($validated);

        return redirect()->route('posts.index')
            ->with('success', 'Post created successfully.');
    }

    // Update a post
    public function update(Request $request, Post $post)
    {
        $this->ensureCanManage($post);

        $validated = $this->validatePost($request);
        unset($validated['image']);

        if ($request->hasFile('image')) {
            if ($post->image) {
                Storage::disk('public')->delete($post->image);
            }

            $validated['image'] = $request->file('image')->store('posts', 'public');
        }

        $post->update($validated);

        return back()->with('success', 'Post updated successfully.');
    }

    // Delete a post
    public function destroy(Post $post)
    {
        $this->ensureCanManage($post);

        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }

        $post->delete();

        return back()->with('success', 'Post deleted successfully.');
    }

    // Same rules for create and update
    private function validatePost(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
            'status' => 'required|boolean',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
    }

    // Authors can only change their own posts
    private function ensureCanManage(Post $post): void
    {
        abort_unless(
            $post->user_id == Auth::id() || Auth::user()->can('view all posts'),
            403
        );
    }
}   
