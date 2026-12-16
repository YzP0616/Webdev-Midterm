@extends('common.main')

@section('content')
    <form class="container" method="POST" action="{{ route('add') }}">
        @csrf

        <h2>Add User</h2>

        <div class="mb-3">
            <label>First Name</label>
            <input type="text" name="first_name" class="form-control"
                value="{{ old('first_name') }}" required>
            @error('first_name')
                <div style="color: red;">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label>Last Name</label>
            <input type="text" name="last_name" class="form-control"
                value="{{ old('last_name') }}" required>
            @error('last_name')
                <div style="color: red;">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" class="form-control"
                value="{{ old('username') }}" required>
            @error('username')
                <div style="color: red;">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label>City</label>
            <input type="text" name="city" class="form-control"
                value="{{ old('city') }}">
            @error('city')
                <div style="color: red;">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label>ZIP</label>
            <input type="text" name="zip" class="form-control"
                value="{{ old('zip') }}">
            @error('zip')
                <div style="color: red;">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="status_id" class="form-select">
                <option value="">No Status</option>

                @foreach ($statuses as $status)
                    <option value="{{ $status->id }}"
                        {{ old('status_id') == $status->id ? 'selected' : '' }}>
                        {{ $status->display_name }}
                    </option>
                @endforeach
            </select>
            @error('status_id')
                <div style="color: red;">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Add User</button>
        <a href="{{ url('/users') }}" class="btn btn-secondary">Cancel</a>

    </form>

@endsection
