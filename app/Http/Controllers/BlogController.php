<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $query = Blog::with('author', 'category');

        if ($request->q) {
            $query->where('title', 'like', '%' . $request->q . '%');
        }
        if ($request->author_id) {
            $query->where('author_id', $request->author_id);
        }
        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->tag) {
            $blogIds = DB::table('blog_tag')->where('tag_id', $request->tag)->pluck('blog_id');
            $query->whereIn('idblogs', $blogIds);
        }

        $blogs = $query->orderBy('created_at', 'desc')->paginate(9)->withQueryString();

        return view('blogs.index', [
            'blogs' => $blogs,
            'users' => DB::table('users')->get(),
            'categories' => DB::table('categories')->get(),
        ]);
    }

    public function create()
    {
        return view('blogs.create', [
            'blog' => null,
            'selected' => [],
            'users' => DB::table('users')->get(),
            'categories' => DB::table('categories')->get(),
            'tags' => DB::table('tags')->get(),
        ]);
    }

    public function edit($id)
    {
        $blog = DB::table('blogs')->where('idblogs', $id)->whereNull('deleted_at')->first();

        if ($blog == null) {
            return redirect()->route('blogs.index');
        }

        $selected = [];
        foreach (DB::table('blog_tag')->where('blog_id', $id)->get() as $row) {
            $selected[] = $row->tag_id;
        }

        return view('blogs.create', [
            'blog' => $blog,
            'selected' => $selected,
            'users' => DB::table('users')->get(),
            'categories' => DB::table('categories')->get(),
            'tags' => DB::table('tags')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'author_id' => 'required|exists:users,id',
            'category_id' => 'nullable|exists:categories,id',
            'title' => 'required|max:255',
            'description' => 'nullable|max:255',
            'body' => 'required',
        ]);

        $description = $request->description;
        if ($description == null) {
            $description = '';
        }

        $id = DB::table('blogs')->insertGetId([
            'author_id' => $request->author_id,
            'category_id' => $request->category_id,
            'title' => $request->title,
            'description' => $description,
            'body' => $this->cleanBody($request->body),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if ($request->tags) {
            foreach ($request->tags as $tagId) {
                DB::table('blog_tag')->insert(['blog_id' => $id, 'tag_id' => $tagId]);
            }
        }

        return redirect()->route('blogs.index')->with('success', 'Blog published!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'author_id' => 'required|exists:users,id',
            'category_id' => 'nullable|exists:categories,id',
            'title' => 'required|max:255',
            'description' => 'nullable|max:255',
            'body' => 'required',
        ]);

        $description = $request->description;
        if ($description == null) {
            $description = '';
        }

        DB::table('blogs')->where('idblogs', $id)->update([
            'author_id' => $request->author_id,
            'category_id' => $request->category_id,
            'title' => $request->title,
            'description' => $description,
            'body' => $this->cleanBody($request->body),
            'updated_at' => now(),
        ]);

//tag replacement
        DB::table('blog_tag')->where('blog_id', $id)->delete();

        if ($request->tags) {
            foreach ($request->tags as $tagId) {
                DB::table('blog_tag')->insert(['blog_id' => $id, 'tag_id' => $tagId]);
            }
        }

        return redirect()->route('blogs.index')->with('success', 'Blog updated!');
    }

    public function destroy($id)
    {
//trash
        DB::table('blogs')->where('idblogs', $id)->update(['deleted_at' => now()]);

        return redirect()->route('blogs.index')->with('success', 'Blog moved to Trash');
    }

//editor only edit
    private function cleanBody($body)
    {
        $clean = htmlspecialchars($body, ENT_QUOTES, 'UTF-8', false);

        $allowed = ['div', 'br', 'strong', 'em', 'del', 'h1', 'blockquote', 'ul', 'ol', 'li', 'pre', 'a'];

        foreach ($allowed as $tag) {
            $clean = str_replace('&lt;' . $tag . '&gt;', '<' . $tag . '>', $clean);
            $clean = str_replace('&lt;/' . $tag . '&gt;', '</' . $tag . '>', $clean);
        }


        return preg_replace('/&lt;a href=&quot;(https?:.*?)&quot;&gt;/', '<a href="$1">', $clean);
    }
}