@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h3>Donation Form</h3>

    @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('collector.storeDonation') }}" method="POST" id="donationForm">
        @csrf

        <div class="mb-3">
            <label for="place" class="form-label">Place:</label>
            <select id="place" class="form-select" required>
                <option value="">-- Select Place --</option>
                @foreach ($places as $place)
                <option value="{{ $place }}">{{ $place }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="user" class="form-label">User Name:</label>
            <select id="user" name="user_id" class="form-select" required>
                <option value="">-- Select User --</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="address" class="form-label">Address:</label>
            <input type="text" id="address" class="form-control" readonly>
        </div>

        <div class="mb-3">
            <label for="mobile" class="form-label">Mobile:</label>
            <input type="text" id="mobile" class="form-control" readonly>
        </div>

        <div class="mb-3">
            <label for="date" class="form-label">Date:</label>
            <input type="date" id="date" name="date" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="amount" class="form-label">Amount:</label>
            <input type="number" id="amount" name="amount" class="form-control" min="1" step="0.01" required>
        </div>
        {{-- Payment Mode --}}

        <div class="mb-3">
            <label for="payment_mode" class="form-label">Payment Mode:</label>
            <select id="payment_mode" name="payment_mode" class="form-select" required>
                <option value="">-- Select Payment Mode --</option>
                <option value="cash">Cash</option>
                <option value="account">Account</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary mt-3">Submit Donation</button>
    </form>
</div>

<!-- Use jQuery CDN -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<script>
    $(document).ready(function() {
            $('#place').on('change', function() {
                let place = $(this).val();
                $('#user').empty().append('<option value="">-- Select User --</option>');
                $('#address').val('');
                $('#mobile').val('');

                if (place) {
                    $.ajax({
                        url: "{{ url('collector/get-users') }}/" + place,
                        type: 'GET',
                        success: function(users) {
                            $.each(users, function(index, user) {
                                let paymentDate = user.latest_payment_date !==
                                    'No Payments' ?
                                    ` (Last Payment: ${user.latest_payment_date})` : '';
                                $('#user').append(
                                    `<option value="${user.id}">${user.name}${paymentDate}</option>`
                                    );
                            });
                        }
                    });
                }
            });
            $('#user').on('change', function() {
                let userId = $(this).val();
                $('#address').val('');
                $('#mobile').val('');
                if (userId) {
                    $.ajax({
                        url: "{{ url('collector/get-user-details') }}/" + userId,
                        type: 'GET',
                        success: function(user) {
                            $('#address').val(user.address);
                            $('#mobile').val(user.mobile);
                        }
                    });
                }
            });
        });
</script>
@endsection