@extends('common.main')

@section('content')
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Users</h2>
            <a href="{{ url('/users/create') }}" class="btn btn-primary">
                + Add user
            </a>
        </div>

        <form method="GET" action="{{ url('/users') }}" class="row g-2 mb-3">
            <div class="col-md-5">
                <input
                    type="text"
                    name="q"
                    class="form-control"
                    placeholder="Search name or username..."
                    value="{{ request('q') }}">
            </div>
            <div class="col-md-3">
                <select name="status_id" class="form-select">
                    <option value="">All Statuses</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status->id }}"
                            {{ request('status_id') == $status->id ? 'selected' : '' }}>
                            {{ $status->display_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    Filter
                </button>
            </div>

            <div class="col-md-2">
                <a href="{{ url('/users') }}" class="btn btn-secondary w-100">
                    Reset
                </a>
            </div>
        </form>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Username</th>
                    <th>City</th>
                    <th>ZIP</th>
                    <th>Status</th>
                    <th>Blogs</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td>{{ $user->first_name }}</td>
                        <td>{{ $user->last_name }}</td>
                        <td>{{ $user->username }}</td>
                        <td>{{ $user->city }}</td>
                        <td>{{ $user->zip }}</td>
                        <td>
                            @if ($user->status_id == null)
                                <span class="badge bg-secondary">
                                    No status
                                </span>
                            @elseif (strtolower($user->display_name) == 'active')
                                <span class="badge bg-success">
                                    Active
                                </span>
                            @elseif (strtolower($user->display_name) == 'inactive')
                                <span class="badge bg-warning">
                                    Inactive
                                </span>
                            @else
                                <span class="badge bg-danger">
                                    {{ $user->display_name }}
                                </span>
                            @endif
                        </td>
                        <td>
                            -
                            <!-- edit na lang sa blogs dito siguro -->
                        </td>
                        <td>
                            <div class="d-flex gap-3">
                                <a href="{{ route('users.edit', $user->id) }}" class="btn text-primary">
                                    Edit
                                </a>

                                <form method="POST" action="{{ route('users.delete', $user->id) }}">
                                    @csrf
                                    @method('DELETE')

                                    <!-- add na lang siguro yung sa trash dito -->
                                    <button type="submit" class="btn text-danger">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="3">
                            No users found
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <nav aria-label="Page navigation example">
            <ul class="pagination">
                <li class="page-item {{ $users->onFirstPage() ? 'disabled' : '' }}">
                    <a class="page-link" href="{{ $users->previousPageUrl() ?? '#' }}">
                        Previous
                    </a>
                </li>
                @foreach ($users->getUrlRange(1, $users->lastPage()) as $page => $url)
                    <li class="page-item {{ $users->currentPage() == $page ? 'active' : '' }}">
                        <a class="page-link" href="{{ $url }}">
                            {{ $page }}
                        </a>
                    </li>
                @endforeach
                <li class="page-item {{ $users->hasMorePages() ? '' : 'disabled' }}">
                    <a class="page-link" href="{{ $users->nextPageUrl() ?? '#' }}">
                        Next
                    </a>
                </li>
            </ul>
        </nav>
    </div>

@endsection
