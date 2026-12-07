@extends('layouts.app')

@section('title', 'Departures')

@section('content')
    <section class="page-header">
        <div class="container" style="display:flex;justify-content:space-between;align-items:flex-end;gap:20px;flex-wrap:wrap;">
            <div>
                <span class="eyebrow">Departures</span>
                <h1>Departure Schedules</h1>
                <p>Plan your journey with ease.</p>
            </div>
            <span class="date-chip">@include('partials.icon', ['name' => 'calendar']) {{ $date->format('D, d M Y') }}</span>
        </div>
    </section>

    <section class="section" style="padding-top:36px;">
        <div class="container">
            <form class="filter-bar" method="GET" action="{{ route('departures') }}">
                <div class="form-group">
                    <label for="date">Date</label>
                    <input class="input" type="date" id="date" name="date" value="{{ $date->toDateString() }}">
                </div>
                <div class="form-group">
                    <label for="time">From time</label>
                    <input class="input" type="time" id="time" name="time" value="{{ request('time') }}">
                </div>
                <div class="form-group">
                    <label for="route">Route</label>
                    <select class="select" id="route" name="route">
                        <option value="">All routes</option>
                        @foreach ($routes as $r)
                            <option value="{{ $r->RouteID }}" @selected(request('route') == $r->RouteID)>{{ $r->code }} · {{ $r->label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="destination">Destination</label>
                    <input class="input" id="destination" name="destination" value="{{ request('destination') }}" placeholder="Any">
                </div>
                <button class="btn btn-primary" type="submit">@include('partials.icon', ['name' => 'search']) Filter</button>
                @if (request()->hasAny(['time', 'route', 'destination']))
                    <a href="{{ route('departures') }}" class="btn btn-outline">Reset</a>
                @endif
            </form>

            @include('public.partials.departures-table', ['departures' => $departures])

            <p class="map-note" style="display:flex;gap:6px;align-items:center;">
                @include('partials.icon', ['name' => 'info']) Times shown are timetabled departures for the selected day. Status reflects the route's current service status and is not live tracking.
            </p>
        </div>
    </section>
@endsection
