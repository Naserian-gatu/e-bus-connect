@extends('layouts.admin', ['area' => 'user'])

@section('title', 'Booking History')

@section('content')
    <div class="dash-header">
        <div>
            <h1>Booking History</h1>
            <p>Your previous trips and bookings.</p>
        </div>
    </div>

    <div class="card empty-state">
        <span class="icon-wrap round">@include('partials.icon', ['name' => 'ticket'])</span>
        <h3>No bookings yet</h3>
        <p>Online booking isn't available yet. Check departures and pay on board.</p>
        <a href="{{ route('departures') }}" class="btn btn-primary">View Departures</a>
    </div>
@endsection
