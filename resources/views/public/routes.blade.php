@extends('layouts.app')

@section('title', 'Routes')

@section('content')
    <section class="page-header">
        <div class="container">
            <span class="eyebrow">Routes</span>
            <h1>Available Routes</h1>
            <p>Find your perfect route.</p>
        </div>
    </section>

    <section class="section" style="padding-top:36px;">
        <div class="container">
            <form class="filter-bar" method="GET" action="{{ route('routes.index') }}" role="search">
                <div class="form-group">
                    <label for="from">From</label>
                    <div class="input-icon">
                        @include('partials.icon', ['name' => 'pin'])
                        <input class="input" id="from" name="from" value="{{ $from }}" placeholder="e.g. Nairobi Central">
                    </div>
                </div>
                <div class="form-group">
                    <label for="to">To</label>
                    <div class="input-icon">
                        @include('partials.icon', ['name' => 'flag'])
                        <input class="input" id="to" name="to" value="{{ $to }}" placeholder="e.g. Westlands">
                    </div>
                </div>
                <button class="btn btn-primary" type="submit">@include('partials.icon', ['name' => 'search']) Search</button>
                @if ($from || $to)
                    <a href="{{ route('routes.index') }}" class="btn btn-outline">Clear</a>
                @endif
            </form>

            @if (count($routes))
                <div class="split">
                    <div>
                        <p class="text-muted small" style="margin-bottom:14px;">{{ count($routes) }} {{ Str::plural('route', count($routes)) }} found</p>
                        <div class="route-list">
                            @foreach ($routes as $route)
                                @include('public.partials.route-item', ['route' => $route])
                            @endforeach
                        </div>
                    </div>
                    <div class="sticky">
                        @include('partials.route-map', [
                            'stops' => $routes->first()->stop_names,
                            'label' => $routes->first()->code.' · '.$routes->first()->label,
                        ])
                        <p class="map-note">Route diagram is illustrative and not to scale.</p>
                    </div>
                </div>
            @else
                <div class="card empty-state">
                    <span class="icon-wrap round">@include('partials.icon', ['name' => 'route'])</span>
                    <h3>No routes found</h3>
                    <p>Try a different stop name, or browse all routes.</p>
                    <a href="{{ route('routes.index') }}" class="btn btn-primary">Show all routes</a>
                </div>
            @endif
        </div>
    </section>
@endsection
