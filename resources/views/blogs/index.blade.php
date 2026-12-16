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

<div class="row">
    @forelse ($blogs as $blog)
        <div class="col-md-4 mb-3">
            <div class="card h-100">
                <div class="card-body">
                    @if ($blog->category)
                        <span class="badge text-bg-secondary">{{ $blog->category }}</span>
                    @endif
                    <h5 class="card-title mt-2">{{ $blog->title }}</h5>
                    <p class="card-text">{{ \Illuminate\Support\Str::limit($blog->description, 90) }}</p>
                </div>
                <div class="card-footer small">
                    {{ $blog->author }} · {{ date('M j', strtotime($blog->created_at)) }}
                </div>
            </div>
        </div>
    @empty
        <p>No blogs found.</p>
    @endforelse
</div>
@endsection