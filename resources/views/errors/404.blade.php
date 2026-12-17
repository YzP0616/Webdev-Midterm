@extends('common.blogmain')
@section('title', '404 - Page Not Found')

@section('blogcontent')
<div class="row justify-content-center py-4">
    <div class="col-12 col-md-8 col-lg-6">
        <div class="card shadow-sm text-center">
            <div class="card-body p-4 p-sm-5">
                <img
                    src="{{ asset('Fallbackimg.png') }}"
                    alt="Page not found illustration"
                    class="img-fluid mx-auto mb-4"
                    style="max-width: 220px;"
                >

                <h1 class="display-5 fw-bold mb-1">404</h1>
                <h2 class="h5 text-body-secondary mb-3">Page Was Not Found :/</h2>
                <p class="text-body-secondary mb-4">
                    Oh naurrrr! The space station you are looking for doesn't exist or you have inputted wrong coordinates!
                </p>

                <nav class="d-flex flex-wrap justify-content-center gap-2" aria-label="MyBlog navigation">
                    <a href="{{ route('blogs.index') }}" class="btn btn-primary">Blogs</a>
                    <a href="{{ route('user.list') }}" class="btn btn-outline-secondary">Users</a>
                    <a href="{{ route('blogs.create') }}" class="btn btn-outline-secondary">New Blog</a>
                    <a href="{{ route('trash.index') }}" class="btn btn-outline-secondary">Trash</a>
                </nav>
            </div>
        </div>
    </div>
</div>
@endsection
