<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $categoriesCount = Category::count();

        $postsCount = Auth::user()->can('view all posts')
            ? Post::count()
            : Post::where('user_id', Auth::id())->count();

        if (Auth::user()->can('view users')) {
            $usersCount = User::count();
        } else {
            $usersCount = null;
        }

        return view('admin.dashboard', compact('categoriesCount', 'postsCount', 'usersCount'));
    }

    public function destroy(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Logged Out Successfully!');
    }
}
