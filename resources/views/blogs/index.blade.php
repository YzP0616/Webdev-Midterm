@extends('common.blogmain')
@section('title', 'Blogs')

@section('blogcontent')
<div class="d-flex justify-content-between mb-3">
    <h4>Blogs</h4>
    <a href="{{ route('blogs.create') }}" class="btn btn-dark">New blog</a>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<form action="{{ route('blogs.index') }}" method="GET" class="row g-2 mb-3">
    <div class="col-md-4">
        <input type="text" name="q" class="form-control" placeholder="Search title" value="{{ request('q') }}">
    </div>
    <div class="col-md-3">
        <select name="author_id" class="form-select">
            <option value="">All authors</option>
            @foreach ($users as $user)
                <option value="{{ $user->id }}" @if (request('author_id') == $user->id) selected @endif>{{ $user->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <select name="category_id" class="form-select">
            <option value="">All categories</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @if (request('category_id') == $category->id) selected @endif>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <button class="btn btn-dark">Filter</button>
        <a href="{{ route('blogs.index') }}" class="btn btn-link">Reset</a>
    </div>
</form>

<div class="row">
    @forelse ($blogs as $blog)
        <div class="col-md-4 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    @if ($blog->category)
                        <span class="badge text-bg-secondary">{{ $blog->category->name }}</span>
                    @endif
                    <h5 class="card-title mt-2">
                        <a href="{{ url('/blogs/' . $blog->idblogs) }}">{{ $blog->title }}</a>
                    </h5>
                    <p class="card-text">{{ mb_substr($blog->description, 0, 90) }}</p>
                </div>
                <div class="card-footer d-flex justify-content-between align-items-center small">
                    <span>{{ $blog->author->name }} · {{ date('M j', strtotime($blog->created_at)) }}</span>
                    <div class="d-flex gap-1">
                        <a href="{{ route('blogs.edit', $blog->idblogs) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form action="{{ route('blogs.delete', $blog->idblogs) }}" method="POST" onsubmit="return confirm('Move this blog to Trash?')">
                            @csrf
                            <button class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <p>No blogs found.</p>
    @endforelse
</div>

{{ $blogs->links('pagination::bootstrap-5') }}
@endsection