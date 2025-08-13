@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
 
<div class="container-fluid mt-5">

      <a href="{{ route('admin.donation.form') }}" class="btn btn-success mb-3 "> New Donation </a>
      <a href="#" class="btn btn-primary mb-3">
    SMS Balance: {{ number_format((float) $smsBalance, 2) ?? 'Not Available' }}
</a>
      {{-- <div class="card">
    <div class="card-body">
        <h5>SMS Balance</h5>
        <p>{{ $smsBalance ?? 'Not Available' }}</p>
    </div>
</div> --}}


    <!-- Stat Cards -->
    <div class="row g-4 mb-4">
            <div class="col-12 col-md-6 col-lg-3">
                <div class="card text-white bg-primary h-100">
                    <a class="card_link" href="{{route('admin.donations.index')}}">
                    <div class="card-body">
                        <h5 class="card-title">Total Collection</h5>
                        <p class="card-text">₹ {{ number_format($totalCollection, 2) }}</p>
                    </div>
                    </a>
                </div>
            </div>

        <div class="col-12 col-md-6 col-lg-3">
            <div class="card text-white bg-success h-100">
                 <a class="card_link" href="{{route('admin.donations.today')}}">
                <div class="card-body">
                    <h5 class="card-title">Today's Collection</h5>
                    <p class="card-text">₹ {{ number_format($todayCollection, 2) }}</p>
                </div>
                </a>
            </div>
        </div>

        <div class="col-12 col-md-6 col-lg-3">
            <div class="card text-white bg-warning h-100">
                  <a class="card_link" href="{{route('admin.collectors.index')}}">
                <div class="card-body">
                    <h5 class="card-title">Total Collectors</h5>
                    <p class="card-text">{{ $totalCollectors }}</p>
                </div>
                  </a>
            </div>
        </div>

        <div class="col-12 col-md-6 col-lg-3">
            <div class="card text-white bg-danger h-100">
                 <a class="card_link" href="{{route('admin.users')}}">
                <div class="card-body">
                    <h5 class="card-title">Total Users</h5>
                    <p class="card-text">{{ $totalUsers }}</p>
                </div>
                 </a>
            </div>
        </div>
    </div>

    <!-- Chart and Activities -->
    <div class="row g-4">
        <!-- Chart -->
        <div class="col-12 col-lg-9">
            <div class="card h-100">
                <div class="card-header">
                    Daily Total Collection (Last 7 Days)
                </div>
                <div class="card-body">
                    <canvas id="dailyCollectionChart" width="400" height="200"></canvas>
                </div>
            </div>
        </div>

        <!-- Recent Activities -->
        <div class="col-12 col-lg-3">
            <div class="card h-100">
                <div class="card-header">
                    Recent Activities
                </div>
                <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                    @if ($recentActivities->isEmpty())
                        <p>No recent activities found.</p>
                    @else
                        <ul class="list-group">
                            @foreach ($recentActivities as $activity)
                                <li class="list-group-item">
                                    <strong>{{ $activity->user->name ?? 'Unknown User' }}</strong><br>
                                    <span>Paid ₹{{ number_format($activity->amount, 2) }}</span><br>
                                    <small class="text-muted">{{ $activity->created_at->format('d M Y, h:i A') }}</small>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>


@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
       const ctx = document.getElementById('dailyCollectionChart').getContext('2d');

if (window.dailyCollectionChart instanceof Chart) {
    window.dailyCollectionChart.destroy();
}

window.dailyCollectionChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: @json($chartLabels),
        datasets: [{
            label: 'Total Collection (₹)',
            data: @json($chartData),
            fill: false,
            borderColor: '#42A5F5',
            tension: 0.1
        }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});

    </script>
@endsection


