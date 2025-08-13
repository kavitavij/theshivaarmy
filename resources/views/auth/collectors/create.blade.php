@extends('layouts.app')
@section('title', 'Add Collector')

@section('content')
<div class="container mt-4">
    <h3>Add New Collector</h3>
    <form action="{{ route('admin.collectors.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
         <div class="mb-3">
            <label>Phone</label>
            <input type="phone_number" name="phone_number" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Create Collector</button>
    </form>
</div>
@endsection
