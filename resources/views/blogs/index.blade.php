@extends('common.blogmain')
@section('title', 'Blogs')

@section('blogcontent')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Blogs</h4>
    <a href="{{ route('blogs.create') }}" class="btn btn-dark">New blog</a>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<form action="{{ route('blogs.index') }}" method="GET" class="row g-2 align-items-center mb-3">
    <div class="col-md-4">
        <input type="text" name="q" class="form-control" placeholder="Search title" value="{{ request('q') }}">
    </div>
    <div class="col-md-3">
        <select name="author_id" class="form-select">
            <option value="">All authors</option>
            @foreach ($authors as $author)
                <option value="{{ $author->blogusers_id }}" @selected(request('author_id') == $author->blogusers_id)>
                    {{ $author->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <select name="category_id" class="form-select">
            <option value="">All categories</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2 d-flex align-items-center gap-1">
        <button type="submit" class="btn btn-dark flex-grow-1">Filter</button>
        <a href="{{ route('blogs.index') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

@if ($activeTag)
    <div class="mb-3">
        <span class="badge text-bg-info">Filtered by tag: #{{ $activeTag->name }}</span>
        <a href="{{ route('blogs.index', request()->except('tag', 'page')) }}" class="small ms-2">Clear tag</a>
    </div>
@endif

<div class="row">
    @forelse ($blogs as $blog)
        <div class="col-md-4 mb-3">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    @if ($blog->category)
                        <span class="badge text-bg-secondary">{{ $blog->category->name }}</span>
                    @endif
                    <h5 class="card-title mt-2">
                        <a href="{{ route('blogs.show', $blog->idblogs) }}" class="text-decoration-none link-body-emphasis">
                            {{ $blog->title }}
                        </a>
                    </h5>
                    <p class="card-text text-body-secondary small">
                        {{ \Illuminate\Support\Str::limit($blog->description, 90) }}
                    </p>
                </div>
                <div class="card-footer bg-body-tertiary d-flex justify-content-between align-items-center small">
                    <span class="text-body-secondary">
                        {{ $blog->author?->name ?? 'Unknown' }}
                        @if ($blog->created_at)
                            · {{ $blog->created_at->format('M j') }}
                        @endif
                    </span>
                    <div class="d-flex gap-1">
                        <a href="{{ route('blogs.edit', $blog->idblogs) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <button
                            type="button"
                            class="btn btn-sm btn-outline-danger"
                            data-bs-toggle="modal"
                            data-bs-target="#deleteConfirmModal"
                            data-action="{{ route('blogs.delete', $blog->idblogs) }}"
                            data-method="DELETE"
                            data-title="Delete blog?"
                            data-message="“{{ $blog->title }}” will be moved to Trash and can be restored."
                            data-button-label="Delete">
                            Delete
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert bg-body-tertiary border text-center text-body-secondary py-4">
                No blogs found.
            </div>
        </div>
    @endforelse
</div>

{{ $blogs->links('pagination::bootstrap-5') }}
@endsection
