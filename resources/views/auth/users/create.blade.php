@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h3>Add New User</h3>

    <form action="{{ route('admin.users.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Name:</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email:</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="place" class="form-label">Place:</label>
            <input type="text" name="place" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="address" class="form-label">Address:</label>
            <input type="text" name="address" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="mobile" class="form-label">Mobile:</label>
            <input type="text" name="mobile" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success">Add User</button>
    </form>
</div>
@endsection
