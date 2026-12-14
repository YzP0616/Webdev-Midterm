<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BlogUserController extends Controller
{
    public function blogindex()
    {
        return view('user.blogusers');
    }

    // Add a new author
    public function addBlogUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:45',
            'email' => 'required|email|max:45',
        ]);

        DB::table('blogusers')->insert([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
        ]);

        return redirect()->route('bloguser.list')
            ->with('success', 'Author registered successfully!');
    }

    // Display the create blog form
    public function createBlog()
    {
        $blogusers = DB::table('blogusers')->orderBy('name')->get();

        return view('user.createblog', [
            'blogusers' => $blogusers,
        ]);
    }

    // Save a new blog
    public function storeBlog(Request $request)
    {
        $request->validate([
            'author_id' => 'required|integer|exists:blogusers,blogusers_id',
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        DB::table('blogs')->insert([
            'author_id' => $request->input('author_id'),
            'title' => $request->input('title'),
            'description' => $request->input('description'),
            'body' => $request->input('body'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('bloguser.list')
            ->with('success', 'Blog published successfully!');
    }

    // Display all blogs
    public function getAllBlogs()
    {
        $blogs = DB::table('blogs')
            ->join('blogusers', 'blogs.author_id', '=', 'blogusers.blogusers_id')
            ->select(
                'blogs.*',
                'blogusers.name as author'
            )
            ->orderByDesc('blogs.created_at')
            ->orderByDesc('blogs.idblogs')
            ->get();

        return view('user.myblog', ['blogs' => $blogs]);
    }

}
