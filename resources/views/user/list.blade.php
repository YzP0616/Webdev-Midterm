@extends('common.main')
@section('title', 'Users')
@section('inline_success_alert', true)

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h4 class="mb-0">Users</h4>
        <a href="{{ route('users.create') }}" class="btn btn-primary">
            Add user
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form method="GET" action="{{ route('user.list') }}" class="card card-body bg-body-tertiary border mb-3">
        <div class="row g-2 align-items-end">
            <div class="col-12 col-md-6 col-xl-4">
                <label for="userSearchInput" class="form-label small text-body-secondary mb-1">Search</label>
                <input
                    id="userSearchInput"
                    type="text"
                    name="q"
                    class="form-control"
                    placeholder="Search name or email..."
                    value="{{ request('q') }}">
            </div>
            <div class="col-12 col-sm-6 col-md-6 col-xl-2">
                <label for="userStatusFilter" class="form-label small text-body-secondary mb-1">Status</label>
                <select id="userStatusFilter" name="status_id" class="form-select {{ request()->filled('status_id') ? 'filter-select-active' : '' }}">
                    <option value="">All statuses</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status->id }}"
                            {{ request('status_id') == $status->id ? 'selected' : '' }}>
                            {{ $status->display_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-4 col-xl-2">
                <label for="userDateFrom" class="form-label small text-body-secondary mb-1">Created from</label>
                <input id="userDateFrom" type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
            </div>
            <div class="col-6 col-md-4 col-xl-2">
                <label for="userDateTo" class="form-label small text-body-secondary mb-1">Created to</label>
                <input id="userDateTo" type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
            </div>
            <div class="col-12 col-md-4 col-xl-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1">Filter</button>
                <a href="{{ route('user.list') }}" class="btn btn-outline-secondary text-nowrap">Reset</a>
            </div>
        </div>
        @if ($sort)
            <input type="hidden" name="sort" value="{{ $sort }}">
            <input type="hidden" name="direction" value="{{ $direction }}">
        @endif
    </form>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
            <div class="d-flex align-items-center gap-3">
                <div class="form-check mb-0">
                    <input class="form-check-input" type="checkbox" id="selectAllUsers">
                    <label class="form-check-label small" for="selectAllUsers">Select All</label>
                </div>
                <span class="small text-body-secondary" id="usersSelectedCount">0 selected</span>
            </div>

            <button
                type="button"
                id="bulkDeleteUsersBtn"
                class="btn btn-sm btn-danger"
                disabled
                data-bs-toggle="modal"
                data-bs-target="#deleteConfirmModal"
                data-action="{{ route('users.bulk-delete') }}"
                data-method="DELETE"
                data-bulk-selector=".user-bulk-checkbox"
                data-bulk-label="users"
                data-button-label="Delete">
                <i class="bi bi-trash me-1"></i>Bulk Delete
            </button>
        </div>

        @php
            $sortLink = function (string $column) use ($sort, $direction) {
                $nextDir = ($sort === $column && $direction === 'asc') ? 'desc' : 'asc';
                return route('user.list', array_merge(request()->except('page'), [
                    'sort' => $column,
                    'direction' => $nextDir,
                ]));
            };
            $sortIcon = function (string $column) use ($sort, $direction) {
                if ($sort !== $column) {
                    return 'bi-arrow-down-up text-body-secondary';
                }
                return $direction === 'asc' ? 'bi-arrow-up' : 'bi-arrow-down';
            };
        @endphp

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-group-divider">
                    <tr>
                        <th style="width: 40px;" class="text-center text-nowrap">
                            <span class="visually-hidden">Select</span>
                        </th>
                        <th class="text-nowrap">
                            <a href="{{ $sortLink('name') }}" class="text-decoration-none text-body d-inline-flex align-items-center gap-1">
                                <span>Name</span>
                                <i class="bi {{ $sortIcon('name') }} small"></i>
                            </a>
                        </th>
                        <th class="text-nowrap">
                            <a href="{{ $sortLink('email') }}" class="text-decoration-none text-body d-inline-flex align-items-center gap-1">
                                <span>Email</span>
                                <i class="bi {{ $sortIcon('email') }} small"></i>
                            </a>
                        </th>
                        <th class="text-nowrap">
                            <a href="{{ $sortLink('status') }}" class="text-decoration-none text-body d-inline-flex align-items-center gap-1">
                                <span>Status</span>
                                <i class="bi {{ $sortIcon('status') }} small"></i>
                            </a>
                        </th>
                        <th class="text-nowrap">
                            <a href="{{ $sortLink('blogs_count') }}" class="text-decoration-none text-body d-inline-flex align-items-center gap-1">
                                <span>Blogs</span>
                                <i class="bi {{ $sortIcon('blogs_count') }} small"></i>
                            </a>
                        </th>
                        <th class="text-nowrap">
                            <a href="{{ $sortLink('created_at') }}" class="text-decoration-none text-body d-inline-flex align-items-center gap-1">
                                <span>Date Created</span>
                                <i class="bi {{ $sortIcon('created_at') }} small"></i>
                            </a>
                        </th>
                        <th class="text-nowrap">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td class="text-center">
                                <input class="form-check-input user-bulk-checkbox" type="checkbox"
                                    value="{{ $user->blogusers_id }}" aria-label="Select {{ $user->name }}">
                            </td>
                            <td class="fw-semibold text-break">
                                <a href="{{ route('authors.show', $user->blogusers_id) }}" class="text-decoration-none link-body-emphasis">
                                    {{ $user->name }}
                                </a>
                            </td>
                            <td class="text-break">{{ $user->email }}</td>
                            <td class="text-nowrap">
                                <x-status-badge :status="$user->status" :status-id="$user->status_id" />
                            </td>
                            <td class="text-nowrap">
                                <a href="{{ route('authors.show', $user->blogusers_id) }}" class="text-decoration-none">
                                    {{ $user->blogs_count }} {{ \Illuminate\Support\Str::plural('post', $user->blogs_count) }}
                                </a>
                            </td>
                            <td class="small text-body-secondary text-nowrap">
                                {{ $user->created_at ? $user->created_at->format('M j, Y') : '—' }}
                            </td>
                            <td class="text-nowrap">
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
                            <td colspan="7" class="text-center text-body-secondary py-4">
                                No users found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $users->links('pagination::bootstrap-5') }}

<script>
document.addEventListener('DOMContentLoaded', function () {
    const selectAll = document.getElementById('selectAllUsers');
    const checkboxes = Array.from(document.querySelectorAll('.user-bulk-checkbox'));
    const counter = document.getElementById('usersSelectedCount');
    const bulkBtn = document.getElementById('bulkDeleteUsersBtn');

    const updateBulkState = () => {
        const checkedCount = checkboxes.filter((cb) => cb.checked).length;
        counter.textContent = `${checkedCount} selected`;
        bulkBtn.disabled = checkedCount === 0;
        if (selectAll) {
            selectAll.checked = checkboxes.length > 0 && checkedCount === checkboxes.length;
            selectAll.indeterminate = checkedCount > 0 && checkedCount < checkboxes.length;
        }
    };

    if (selectAll) {
        selectAll.addEventListener('change', () => {
            checkboxes.forEach((cb) => {
                cb.checked = selectAll.checked;
            });
            updateBulkState();
        });
    }

    checkboxes.forEach((cb) => cb.addEventListener('change', updateBulkState));
});
</script>
@endsection
