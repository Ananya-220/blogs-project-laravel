<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SessionsController extends Controller
{
    public function create()
    {
        return view('components.admin.auth.login');
    }

    public function store(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:6', 'max:255'],
        ]);

        if (!Auth::attempt($credentials)) {
            return back()
                ->withErrors([
                    'password' => 'No match found. Try again!',
                ])
                ->withInput();
        }

        $request->session()->regenerate();

        /** @var User $user */
        $user = Auth::user();

        if ($user->hasRole('Admin') || $user->hasRole('Author')) {
            return redirect()->route('dashboard')
                ->with('success', 'Logged In Successfully!');
        }

        return redirect()->route('home')
            ->with('success', 'Logged In Successfully!');
    }
}
