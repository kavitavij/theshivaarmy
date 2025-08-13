@extends('layouts.app')

@section('content')

<div class="container my-5">

 @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <div class="card shadow rounded-4 border-0">
        <div class="card-body">
            <h3 class="mb-4">All Donations List <span class="text-muted fs-6">(Admin View)</span></h3>

            <form method="GET" action="{{ route('admin.donations.index') }}" class="row g-3 mb-4">
                <div class="col-md-3">
                    <input type="text" name="name" value="{{ request('name') }}" class="form-control"
                        placeholder="Search by Name">
                </div>
                <div class="col-md-3">
                    <input type="text" name="place" value="{{ request('place') }}" class="form-control"
                        placeholder="Search by Place">
                </div>
                <div class="col-md-3">
                    <input type="date" name="from_date" value="{{ request('from_date') }}" class="form-control"
                        placeholder="From Date">
                </div>
                <div class="col-md-3">
                    <input type="date" name="to_date" value="{{ request('to_date') }}" class="form-control"
                        placeholder="To Date">
                </div>
                <div class="col-md-12 d-flex gap-2 justify-content-end">
                    <button type="submit" class="btn btn-primary">Search</button>
                    <a href="{{ route('admin.donations.index') }}" class="btn btn-secondary">Reset</a>
                </div>

                <a href="{{ route('admin.donations.export.pdf', request()->query()) }}" class="btn btn-danger"
                    target="_blank">
                    Download PDF
                </a>

            </form>



            <div class="table-responsive">
                <table class="table table-bordered align-middle table-hover">
                    <thead class="table-light text-center">
                        <tr>
                            <th>User Name</th>
                            <th>Place</th>
                            <th>Amount</th>
                            <th>Date</th>
                            <th>Collector Name</th>
                            <th>Payment Mode</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($donations as $donation)
                        <tr>
                            <td>{{ $donation->user->name ?? 'N/A' }}</td>
                            <td>{{ $donation->user->place ?? 'N/A' }}</td>
                            <td>₹ {{ number_format($donation->amount, 2) }}</td>
                            <td>{{ \Carbon\Carbon::parse($donation->date)->format('d M Y') }}</td>
                            <td>
                                @if ($donation->collector)
                                {{ $donation->collector->name }} <span class="text-muted">(Collector)</span>
                                @elseif ($donation->admin)
                                {{ $donation->admin->name }} <span class="text-muted">(Admin)</span>
                                @else
                                <span class="text-muted">N/A</span>
                                @endif
                            </td>
                            <td>{{$donation->payment}}</td>
                            <td>
                                <form action="{{ route('admin.donations.destroy', $donation->id) }}" method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this donation?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger">Delete</button>
                                </form>
                            </td>

                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">No donations found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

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
    </div>
</div>




@endsection