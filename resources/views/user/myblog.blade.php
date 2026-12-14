@extends('common.blogmain')

@section('title', 'My Blogs')

@section('blogcontent')

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">My Blogs</h4>

        <a href="{{ route('blogs.create') }}" class="btn btn-dark">
            New Blog
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th scope="col">Title</th>
                            <th scope="col">Description</th>
                            <th scope="col">Author</th>
                            <th scope="col">Date Created</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($blogs as $blog)
                            <tr>
                                <td class="fw-semibold">{{ $blog->title }}</td>
                                <td>{{ $blog->description }}</td>
                                <td>{{ $blog->author }}</td>
                                <td>
                                    @if ($blog->created_at)
                                        {{ date('M d, Y', strtotime($blog->created_at)) }}
                                    @else
                                        —
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    No blogs published yet. Click <strong>New Blog</strong> to publish your first post.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
        </div>
    </div>

</div>

@endsection

{{-- where the blogs will be posted --}}
