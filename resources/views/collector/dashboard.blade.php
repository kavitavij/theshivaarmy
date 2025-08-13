{{-- <!DOCTYPE html>
<html>
<head>
    <title>Collector Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h2>📦 Collector Dashboard</h2>
        <p>Welcome, <strong>{{ $collector->name }}</strong></p>
        <p>Email: {{ $collector->email }}</p>
        <p>Phone Number: {{ $collector->phone_number }}</p>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-danger">Logout</button>
        </form>
    </div>
</body>
</html> --}}

@extends('layouts.app')

@section('title', 'Collector Dashboard')

@section('content')
    @include('collector.donation-form')
@endsection

