@extends('layouts.app')
@section('title', 'Manage Users')

@section('content')
<div class="container mt-5">
    <h3 class="text-center">Manage Users</h3>

    <a href="{{ route('admin.users.create') }}" class="btn btn-success mb-3 float-end">Add New User</a>

    @if(session('success'))
    <div class="alert alert-success">{{ session(key: 'success') }}</div>
    @endif
    <!-- 🔍 Search Form -->
    <form method="GET" action="{{ route('admin.users') }}" class="mb-3">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Search by name or place"
                value="{{ request()->search }}">
            <button class="btn btn-primary" type="submit">Search</button>
        </div>
    </form>
    {{-- <form method="GET" action="{{ route('admin.users') }}" class="mb-3">
    <div class="input-group">
        <input 
            type="text" 
            name="search" 
            class="form-control" 
            placeholder='Search by name or place'
            value="{{ request()->search }}"> 
                                
        <select name="active" class="form-select">
            <option value="">All</option>
            <option value="1" {{ request()->active == '1' ? 'selected' : '' }}>Active</option>
            <option value="0" {{ request()->active == '0' ? 'selected' : '' }}>Deactive</option>
        </select>

        <button class="btn btn-primary" type="submit">Search</button>
    </div>
</form> --}}


    <!-- Responsive Table Wrapper -->
    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th scope="col">Name</th>
                    <th scope="col">Email</th>
                    <th scope="col">Place</th>
                    <th scope="col">Address</th>
                    <th scope="col">Mobile</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->place }}</td>
                    <td>{{ $user->address }}</td>
                    <td>{{ $user->mobile }}</td>
                    <td>
                        <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-sm btn-primary">Edit</a>
                        {{-- <form action="{{ route('admin.users.delete', $user->id) }}" method="POST"
                            style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger"
                                onclick="return confirm('Are you sure you want to delete this user?')">Delete</button>
                        </form> --}}
                        @if($user->active)
                        <a href="{{ route('admin.users.deactivate', $user->id) }}"
                            class="btn btn-sm btn-danger">Delete</a>
                        @else
                        <a href="{{ route('admin.users.activate', $user->id) }}"
                            class="btn btn-sm btn-info">Activate</a>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>


    <div class="d-flex justify-content-left mt-3">
        {{ $users->links('pagination::bootstrap-5') }}
    </div>

</div>
@endsection