<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $blogs = DB::table('blogs')
            ->join('users', 'blogs.author_id', '=', 'users.id')
            ->leftJoin('categories', 'blogs.category_id', '=', 'categories.id')
            ->select('blogs.*', 'users.name as author', 'categories.name as category')
            ->whereNull('blogs.deleted_at')
            ->orderByDesc('blogs.created_at')
            ->get();

        return view('blogs.index', compact('blogs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = DB::table('users')->get();
        $categories = DB::table('categories')->get();
        $tags = DB::table('tags')->get();

        return view('blogs.create', compact('users', 'categories', 'tags' ));
    }

    /**
     * Store a newly created resource in storage.
     */

    /**
     * Display the specified resource.
        */
    public function store(Request $request)
    {
        $request->validate([
            'author_id' => 'required|exists:users,id',
            'category_id' => 'nullable|exists:categories,id',
            'title' => 'required|max:255',
            'description' => 'nullable|max:255',
            'body' => 'required',
            'tags.*' => 'exists:tags,id',
        ]);

        $blogId = DB::table('blogs')->insertGetId([
            'author_id' => $request->input('author_id'),
            'category_id' => $request->input('category_id'),
            'title' => $request->input('title'),
            'description' => $request->input('description') ?? '',
            'body' => $request->input('body'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        foreach ($request->input('tags', []) as $tagId) {
            DB::table('blog_tag')->insert(['blog_id' => $blogId, 'tag_id' => $tagId]);
        }

        return redirect()->route('blogs.index')->with('success', 'Blog published!');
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
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
