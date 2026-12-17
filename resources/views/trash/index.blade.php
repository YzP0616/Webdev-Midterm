@extends('common.blogmain')
@section('title', 'Trash')
@section('inline_success_alert', true)

@section('blogcontent')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Trash</h4>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card shadow-sm mb-4">
    <div class="card-header bg-body-tertiary fw-semibold">Users</div>
    <ul class="list-group list-group-flush">
        @forelse ($deletedUsers as $user)
            <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="min-w-0 text-break">
                    <span class="fw-semibold">{{ $user->name }}</span>
                    <span class="text-body-secondary small ms-2">
                        · deleted {{ $user->deleted_at->diffForHumans() }}
                    </span>
                </div>
                <div class="d-flex flex-wrap gap-2 flex-shrink-0">
                    <form method="POST" action="{{ route('trash.users.restore', $user->blogusers_id) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-sm btn-outline-success">Restore</button>
                    </form>
                    <button
                        type="button"
                        class="btn btn-sm btn-outline-danger"
                        data-bs-toggle="modal"
                        data-bs-target="#deleteConfirmModal"
                        data-action="{{ route('trash.users.destroy', $user->blogusers_id) }}"
                        data-method="DELETE"
                        data-title="Delete user forever?"
                        data-message="{{ $user->name }} and all associated blogs and comments will be permanently removed. This action cannot be undone."
                        data-button-label="Delete forever">
                        Delete forever
                    </button>
                </div>
            </li>
        @empty
            <li class="list-group-item text-body-secondary text-center py-3">
                No deleted users in Trash.
            </li>
        @endforelse
    </ul>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-body-tertiary fw-semibold">Blogs</div>
    <ul class="list-group list-group-flush">
        @forelse ($deletedBlogs as $blog)
            <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="min-w-0 text-break">
                    <span class="fw-semibold">{{ $blog->title }}</span>
                    <span class="text-body-secondary small ms-2">
                        · by {{ $blog->author?->name ?? 'Unknown' }}
                        · deleted {{ $blog->deleted_at->diffForHumans() }}
                    </span>
                </div>
                <div class="d-flex flex-wrap gap-2 flex-shrink-0">
                    <form method="POST" action="{{ route('trash.blogs.restore', $blog->idblogs) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-sm btn-outline-success">Restore</button>
                    </form>
                    <button
                        type="button"
                        class="btn btn-sm btn-outline-danger"
                        data-bs-toggle="modal"
                        data-bs-target="#deleteConfirmModal"
                        data-action="{{ route('trash.blogs.destroy', $blog->idblogs) }}"
                        data-method="DELETE"
                        data-title="Delete blog forever?"
                        data-message="“{{ $blog->title }}” and its comments will be permanently removed. This action cannot be undone."
                        data-button-label="Delete forever">
                        Delete forever
                    </button>
                </div>
            </li>
        @empty
            <li class="list-group-item text-body-secondary text-center py-3">
                No deleted blogs in Trash.
            </li>
        @endforelse
    </ul>
</div>
@endsection
