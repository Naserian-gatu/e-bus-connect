@extends('layouts.admin', ['area' => 'user'])

@section('title', 'Dashboard')

@section('content')
    <div class="dash-header">
        <div>
            <h1>Welcome, {{ auth()->user()->name ?? 'Traveller' }}</h1>
            <p>Plan your next trip.</p>
        </div>
        <a href="{{ route('routes.index') }}" class="btn btn-primary">@include('partials.icon', ['name' => 'search']) Find Routes</a>
    </div>

    <h3 style="margin-bottom:14px;">Quick Actions</h3>
    <div class="grid grid-4" style="margin-bottom:32px;">
        <a href="{{ route('routes.index') }}" class="quick-action">
            <span class="icon-wrap">@include('partials.icon', ['name' => 'route'])</span>
            <div><strong>Find Routes</strong><br><span>Search by stop</span></div>
        </a>
        <a href="{{ route('departures') }}" class="quick-action">
            <span class="icon-wrap">@include('partials.icon', ['name' => 'clock'])</span>
            <div><strong>Departures</strong><br><span>Today's schedule</span></div>
        </a>
        <a href="{{ route('user.saved-routes') }}" class="quick-action">
            <span class="icon-wrap">@include('partials.icon', ['name' => 'bookmark'])</span>
            <div><strong>Saved Routes</strong><br><span>{{ $savedRoutes->count() }} saved</span></div>
        </a>
        <a href="{{ route('profile') }}" class="quick-action">
            <span class="icon-wrap">@include('partials.icon', ['name' => 'user'])</span>
            <div><strong>Profile</strong><br><span>Account settings</span></div>
        </a>
    </div>

    <div class="grid grid-2" style="align-items:start;">
        <div class="card">
            <div class="card-title">
                <h3>Your Saved Routes</h3>
                <a href="{{ route('user.saved-routes') }}" class="link small">View all</a>
            </div>
            @forelse ($savedRoutes as $route)
                <div class="saved-route" style="margin-bottom:10px;">
                    <span class="thumb"></span>
                    <div class="info">
                        <strong>{{ $route->label }}</strong>
                        <span>{{ $route->duration ? $route->duration.' min · ' : '' }}{{ count($route->stop_names) }} stops</span>
                    </div>
                    <a href="{{ route('routes.show', $route->RouteID) }}" class="btn btn-dark btn-sm">View</a>
                </div>
            @empty
                <p class="text-muted" style="margin:0;">You haven't saved any routes yet. <a href="{{ route('routes.index') }}" class="link">Browse routes</a></p>
            @endforelse
        </div>

        <div class="card">
            <div class="card-title">
                <h3>Upcoming Departures</h3>
                <a href="{{ route('departures') }}" class="link small">All</a>
            </div>
            @if ($departures->isEmpty())
                <p class="text-muted" style="margin:0;">No more departures scheduled today.</p>
            @else
                <ol class="timeline">
                    @foreach ($departures as $d)
                        <li>
                            <strong>{{ $d->departs_at?->format('h:i A') }}</strong> · {{ $d->route->label }}
                            <span class="muted">Arrives {{ $d->arrives_at?->format('h:i A') ?? '—' }} · {{ $d->service_status }}</span>
                        </li>
                    @endforeach
                </ol>
            @endif
        </div>
    </div>
@endsection
