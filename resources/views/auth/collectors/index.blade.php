@extends('layouts.app')
@section('title', 'Manage Collectors')

@section('content')


<div class="container mt-4">
    <h3 class="text-center mb-4">Manage Collectors</h3>

    {{-- Add Collector Button --}}
    <a href="{{ route('admin.collectors.create') }}" class="btn btn-success mb-3 float-end">Add New Collector</a>

    {{-- Success Alert --}}
    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    {{--  Search Form --}}
    <form method="GET" action="{{ route('admin.collectors.index') }}" class="mb-3">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Search by Collector Name"
                value="{{ request()->search }}">
            <button class="btn btn-primary" type="submit">Search</button>
        </div>
    </form>

    {{-- Collectors Table --}}
    <table class="table table-bordered table-hover">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th width="180px">Actions</th>
            </tr>
        </thead>
        <tbody>
            @if($collectors->isEmpty())
            <tr>
                <td colspan="4" class="text-center">No Collectors Found.</td>
            </tr>
            @else
            @foreach($collectors as $collector)
            <tr>
                <td>{{ $collector->id }}</td>
                <td>{{ $collector->name }}</td>
                <td>{{ $collector->email }}</td>
                <td>
                    <a href="{{ route('admin.collectors.edit', $collector->id) }}"
                        class="btn btn-sm btn-warning me-1">Edit</a>
                    <form action="{{ route('admin.collectors.delete', $collector->id) }}" method="POST"
                        style="display:inline-block;">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-danger"
                            onclick="return confirm('Are you sure you want to delete this collector?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
            @endif
        </tbody>
    </table>

    {{-- Pagination --}}
    <div class="d-flex justify-content-start mt-3">
        {{ $collectors->links('pagination::bootstrap-5') }}
    </div>
</div>

@endsection