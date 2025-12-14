@extends('admin.master')

@section('content')
<link rel="stylesheet" href="{{ asset('css/booking-search.css') }}">
<link rel="stylesheet" href="{{ asset('css/restaurant-theme.css') }}">
<div class="container mt-4">
    <h2>Booking Search</h2>
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">Find Booking by Booking ID</div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.booking_search') }}">
                <div class="form-group mb-3">
                    <label for="bookingid">Booking ID</label>
                    <input type="text" name="bookingid" id="bookingid" class="form-control"
                           value="{{ request('bookingid') }}" placeholder="Enter Booking ID (e.g., 9)" required>
                </div>
                <button type="submit" class="btn btn-primary">Search</button>
                <a href="{{ route('admin.booking_search') }}" class="btn btn-secondary ms-2">Reset</a>
            </form>
        </div>
    </div>

    @if(isset($booking) && $booking)
    <div class="card mt-3">
        <div class="card-header">Booking Result</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Customer Name</th>
                            <th>Email</th>
                            <th>Date & Time</th>
                            <th>No. of People</th>
                            <th>Special Request</th>
                            <th>Status</th>
                            <th>actions</th>
                        </tr>
                        
                    </thead>
                    <tbody>
                        <tr>
                            <td>{{ $booking->id }}</td>
                            <td>{{ $booking->name }}</td>
                            <td>{{ $booking->email }}</td>
                            <td>
                                @if($booking->datetime) {{ \Carbon\Carbon::parse($booking->datetime)->format('Y-m-d H:i') }} @endif
                            </td>
                            <td>{{ $booking->no_of_people }}</td>
                            <td>{{ $booking->special_request ?? '—' }}</td>
                            <td>{{ ucfirst($booking->status) }}</td>
                            <td>
    <form method="POST" action="{{ route('admin.booking.arrived', $booking->id) }}" style="display:inline;">
        @csrf
        @method('PATCH')
        <button type="submit" class="btn btn-success btn-sm" 
            @if(in_array($booking->status, ['arrived','cancelled'])) disabled @endif>
            Arrived
        </button>
    </form>
    <form method="POST" action="{{ route('admin.booking.cancel', $booking->id) }}" style="display:inline;">
        @csrf
        @method('PATCH')
        <button type="submit" class="btn btn-danger btn-sm"
            @if(in_array($booking->status, ['arrived','cancelled'])) disabled @endif>
            Cancel
        </button>
    </form>
</td>

                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @elseif(request()->has('bookingid'))
        <div class="alert alert-danger mt-3">No bookings found with that ID.</div>
    @endif
</div>
@endsection
