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
    /**
     * Display a listing of the resource.
     */
    public function index(PostDataTable $dataTable)
    {
        $categories = Category::active()->get();

        return $dataTable->render('admin.posts.index-page', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
            'status' => 'required|boolean',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Image upload
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('posts', 'public');
        }

        // Logged-in user
        $validated['user_id'] = Auth::id();

        // Save
        Post::create($validated);

        return redirect()
            ->route('posts.index')
            ->with('success', 'Post created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $post = Post::with(['category', 'user'])->findOrFail($id);

        return view('admin.posts.index-page', compact('post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $post = Post::findOrFail($id);

        $request->validate([
            'title' => 'required',
            'category_id' => 'required',
            'status' => 'required',
            'description' => 'required',
            'image' => 'nullable|image',
        ]);


        $post->update([
            'title' => $request->title,
            'category_id' => $request->category_id,
            'status' => $request->status,
            'description' => $request->description,
        ]);


        if ($request->hasFile('image')) {

            $post->update([
                'image' => $request->file('image')
                    ->store('posts', 'public')
            ]);
        }

        return back()->with('success', 'Post updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $post = Post::findOrFail($id);

        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }
        
        $post->delete();

        return back()->with('success', 'Post deleted successfully.');
    }
}
