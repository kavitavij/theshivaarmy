@extends('layouts.app')

@section('content')
    <div class="container my-5">
        <div class="card shadow rounded-4 border-0">
            <div class="card-body">
                <h3 class="mb-4">
                    @if (request('from_date') && request('to_date'))
                        Donations from {{ \Carbon\Carbon::parse(request('from_date'))->format('d M Y') }}
                        to {{ \Carbon\Carbon::parse(request('to_date'))->format('d M Y') }}
                    @else
                        Today's Donations <span class="text-muted fs-6">(Admin View)</span>
                    @endif
                </h3>

                <form method="GET" action="{{ route('admin.donations.today') }}" class="row g-3 mb-4 align-items-end">
                    <div class="col-md-3">
                        <label for="name" class="form-label">Search by Name</label>
                        <input type="text" name="name" value="{{ request('name') }}" class="form-control"
                            placeholder="Name">
                    </div>
                    <div class="col-md-3">
                        <label for="place" class="form-label">Search by Place</label>
                        <input type="text" name="place" value="{{ request('place') }}" class="form-control"
                            placeholder="Place">
                    </div>
                    <div class="col-md-3">
                        <label for="from_date" class="form-label">From Date</label>
                        <input type="date" name="from_date" value="{{ request('from_date') }}" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label for="to_date" class="form-label">To Date</label>
                        <input type="date" name="to_date" value="{{ request('to_date') }}" class="form-control">
                    </div>

                    <div class="col-md-12 d-flex gap-2 justify-content-end">
                        <button type="submit" class="btn btn-primary">Search</button>
                        <a href="{{ route('admin.donations.today') }}" class="btn btn-secondary">Reset</a>
                    </div>
                     <a href="{{ route('admin.donations.export.today.pdf') }}" class="btn btn-danger">
                        Download PDF
                    </a>
                </form>
               

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light text-center">
                            <tr>
                                <th>User Name</th>
                                <th>Place</th>
                                <th>Amount</th>
                                <th>Date</th>
                                <th>Collector Name</th>
                                <th>Download</th>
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
                                    <td>
                                        <a href="{{ route('admin.donations.user.download', [
                                            'user' => $donation->user->id ?? 0,
                                            'from_date' => request('from_date'),
                                            'to_date' => request('to_date'),
                                        ]) }}"
                                            class="btn btn-sm btn-outline-success">
                                            Download Report
                                        </a>

                                    </td>


                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">No donations found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div>
                        Showing {{ $donations->firstItem() ?? 0 }} to {{ $donations->lastItem() ?? 0 }} of
                        {{ $donations->total() }} entries
                    </div>
                    <div>
                        {{ $donations->appends(request()->query())->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
