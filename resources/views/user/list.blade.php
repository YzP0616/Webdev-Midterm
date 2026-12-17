@extends('common.main')

@section('content')
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Users</h2>
            <a href="{{ route('users.create') }}" class="btn btn-dark">
                Add user
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <form method="GET" action="{{ route('user.list') }}" class="row g-2 align-items-center mb-3">
            <div class="col-md-5">
                <input
                    type="text"
                    name="q"
                    class="form-control"
                    placeholder="Search name or email..."
                    value="{{ request('q') }}">
            </div>
            <div class="col-md-3">
                <select name="status_id" class="form-select">
                    <option value="">All statuses</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status->id }}"
                            {{ request('status_id') == $status->id ? 'selected' : '' }}>
                            {{ $status->display_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-dark w-100">
                    Filter
                </button>
            </div>
            <div class="col-md-2">
                <a href="{{ route('user.list') }}" class="btn btn-outline-secondary w-100">
                    Reset
                </a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-group-divider">
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Blogs</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td class="fw-semibold">{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <x-status-badge :status="$user->status" :status-id="$user->status_id" />
                            </td>
                            <td>
                                {{ $user->blogs_count }} {{ \Illuminate\Support\Str::plural('post', $user->blogs_count) }}
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('users.edit', $user->blogusers_id) }}" class="btn btn-sm btn-outline-primary">
                                        Edit
                                    </a>

                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-danger"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteConfirmModal"
                                        data-action="{{ route('users.delete', $user->blogusers_id) }}"
                                        data-method="DELETE"
                                        data-title="Delete user?"
                                        data-message="{{ $user->name }} will be moved to Trash and can be restored."
                                        data-button-label="Delete">
                                        Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                No users found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $users->links('pagination::bootstrap-5') }}
    </div>
@endsection
