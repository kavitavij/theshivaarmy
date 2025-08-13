@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h3>My Donations List (Collector View)</h3>

    <!-- Search Form -->
    <form method="GET" action="{{ route('collector.donations.index') }}" class="mb-3">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Search by User Name"
                value="{{ request('search') }}">
            <button class="btn btn-outline-primary" type="submit">Search</button>
        </div>
    </form>

    <!-- Donation Table -->
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>User Name</th>
                <th>Place</th>
                <th>Amount</th>
                <th>Date</th>
                <th>Payment Mode</th>
            </tr>
        </thead>
        <tbody>
            @forelse($donations as $donation)
            <tr>
                <td>{{ $donation->user->name ?? 'N/A' }}</td>
                <td>{{ $donation->user->place ?? 'N/A' }}</td>
                <td>{{ $donation->amount }}</td>
                <td>{{ \Carbon\Carbon::parse($donation->date)->format('d-m-Y') }}</td>
                <td>{{$donation->payment_mode}}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4">No donations found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Pagination -->
    {{-- <div class="d-flex justify-content-left">
        {{ $donations->links() }}
    </div> --}}

    <div class="d-flex justify-content-between align-items-center mt-3">
        <div>
            Showing {{ $donations->firstItem() ?? 0 }} to {{ $donations->lastItem() ?? 0 }} of {{
            $donations->total() }} entries
        </div>
        <div>
            {{ $donations->appends(request()->query())->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection