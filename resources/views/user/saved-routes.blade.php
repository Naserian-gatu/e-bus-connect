@extends('layouts.admin', ['area' => 'user'])

@section('title', 'Saved Routes')

@section('content')
    <div class="dash-header">
        <div>
            <h1>Saved Routes</h1>
            <p>Your favourite routes, one tap away.</p>
        </div>
        <a href="{{ route('routes.index') }}" class="btn btn-primary">@include('partials.icon', ['name' => 'plus']) Add Route</a>
    </div>

    @if ($savedRoutes->isEmpty())
        <div class="card empty-state">
            <span class="icon-wrap round">@include('partials.icon', ['name' => 'bookmark'])</span>
            <h3>No saved routes yet</h3>
            <p>Browse routes and tap “Save” to keep them here.</p>
            <a href="{{ route('routes.index') }}" class="btn btn-primary">Browse Routes</a>
        </div>
    @else
        <div class="grid grid-2">
            @foreach ($savedRoutes as $route)
                <div class="card">
                    <div class="card-title">
                        <h3>{{ $route->label }}</h3>
                        <span class="badge">{{ $route->code }}</span>
                    </div>
                    <div class="route-meta" style="margin:0 0 18px;">
                        @if ($route->duration)<span>@include('partials.icon', ['name' => 'clock']) {{ $route->duration }} min</span>@endif
                        <span>@include('partials.icon', ['name' => 'pin']) {{ count($route->stop_names) }} stops</span>
                        @if ($route->fare_from)<span>@include('partials.icon', ['name' => 'wallet']) From KSh {{ number_format($route->fare_from) }}</span>@endif
                    </div>
                    <div style="display:flex;gap:8px;flex-wrap:wrap;">
                        <a href="{{ route('routes.show', $route->RouteID) }}" class="btn btn-primary btn-sm">View Details</a>
                        <a href="{{ route('departures', ['route' => $route->RouteID]) }}" class="btn btn-outline btn-sm">Departures</a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
