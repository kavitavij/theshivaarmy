@extends('layouts.app')
@section('title', 'Edit Collector')

@section('content')
<div class="container mt-4">
    <h3>Edit Collector</h3>
    <form action="{{ route('admin.collectors.update', $collector->id) }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="{{ $collector->name }}" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ $collector->email }}" required>
        </div>
         {{-- <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" value="{{ $collector->password }}" required>
        </div> --}}
        <button type="submit" class="btn btn-success">Update Collector</button>
    </form>
</div>
@endsection
