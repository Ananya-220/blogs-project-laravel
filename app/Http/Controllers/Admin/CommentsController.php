<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\DataTables\CommentsDataTable;
use App\Models\Comment;
use Illuminate\Support\Facades\Auth;

class CommentsController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index(CommentsDataTable $dataTable)
    {
        return $dataTable->render('admin.comments.index-page');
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
        $request->validate([
            'comment' => 'required|string',
        ]);

        Comment::create([
            'user_id' => Auth::id(),
            'post_id' => $request->post_id,
            'comment' => $request->comment,
            'status' => 'pending',
        ]);

        return back()->with(
            'success',
            'Comment submitted and waiting for approval.'
        );
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Comment $comment)
    {
        $comment->load(['user', 'post']);

        return view('admin.comments.edit-comment', compact('comment'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Comment $comment)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $comment->update([
            'status' => $validated['status'],
        ]);

        session()->flash('success', 'Comment status updated successfully.');

        return response()->json([
            'success' => true,
        ]);
    }

    public function delete(Comment $comment)
    {
        return view('admin.comments.delete-comment', compact('comment'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Comment $comment)
    {
        $comment->delete();

        session()->flash('success', 'Comment deleted successfully.');

        return response()->json([
            'success' => true,
        ]);
    }
}
