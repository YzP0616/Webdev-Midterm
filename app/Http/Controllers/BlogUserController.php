<?php

namespace App\Http\Controllers;

use App\Models\BlogUser;
use Illuminate\Http\Request;

class BlogUserController extends Controller
{
    public function blogindex()
    {
        return view('user.blogusers');
    }

    // Add a new author
    public function addBlogUser(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:blogusers,email',
        ]);

        BlogUser::create($validated);

        return redirect()->route('user.list')
            ->with('success', 'User saved');
    }
}
