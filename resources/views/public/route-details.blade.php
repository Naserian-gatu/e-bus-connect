@extends('layouts.app')

@section('title', $route->origin.' to '.$route->destination)

@section('content')
    <section class="page-header">
        <div class="container">
            <a href="{{ route('routes.index') }}" class="breadcrumb">@include('partials.icon', ['name' => 'arrow-left']) All routes</a>
            <h1>Route Details</h1>
            <p style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
                <span class="badge">{{ $route->code }}</span>
                <strong style="color:var(--text)">{{ $route->label }}</strong>
                @include('partials.status', ['status' => $route->Status])
            </p>
        </div>
    </section>

    <section class="section" style="padding-top:36px;">
        <div class="container">
            <div class="split split-details">
                <div class="grid" style="gap:20px;">
                    <div class="card">
                        <div class="stat-list">
                            <div class="stat-row">
                                <span class="icon-wrap">@include('partials.icon', ['name' => 'clock'])</span>
                                <div><div class="label">Estimated Duration</div><div class="value">{{ $route->duration ? $route->duration.' min' : 'Not available' }}</div></div>
                            </div>
                            <div class="stat-row">
                                <span class="icon-wrap">@include('partials.icon', ['name' => 'pin'])</span>
                                <div><div class="label">Stops</div><div class="value">{{ count($route->stop_names) }}</div></div>
                            </div>
                            @if ($route->operator)
                                <div class="stat-row">
                                    <span class="icon-wrap">@include('partials.icon', ['name' => 'bus'])</span>
                                    <div><div class="label">Operator</div><div class="value">{{ $route->operator->OperatorName }}</div></div>
                                </div>
                            @endif
                            @forelse ($route->fares as $fare)
                                <div class="stat-row">
                                    <span class="icon-wrap">@include('partials.icon', ['name' => 'wallet'])</span>
                                    <div>
                                        <div class="label">{{ $fare->FareType ?: 'Fare' }}</div>
                                        <div class="value">
                                            @if ($fare->OffPeakFareAmount) KSh {{ number_format($fare->OffPeakFareAmount) }} <span class="text-muted small">off-peak</span>@endif
                                            @if ($fare->PeakFareAmount)<br>KSh {{ number_format($fare->PeakFareAmount) }} <span class="text-muted small">peak{{ $fare->PeakHours ? ' ('.$fare->PeakHours.')' : '' }}</span>@endif
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="stat-row">
                                    <span class="icon-wrap">@include('partials.icon', ['name' => 'wallet'])</span>
                                    <div><div class="label">Fare</div><div class="value">Not published</div></div>
                                </div>
                            @endforelse
                        </div>
                        <div style="display:flex;gap:10px;margin-top:18px;flex-wrap:wrap;">
                            <a href="#departures" class="btn btn-primary" style="flex:1">View Departures</a>
                            <a href="{{ auth()->check() ? route('user.saved-routes') : route('login') }}" class="btn btn-outline" style="flex:1">@include('partials.icon', ['name' => 'bookmark']) Save</a>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-title"><h3>Stops</h3><span class="text-muted small">{{ count($route->stop_names) }} stops</span></div>
                        <ol class="timeline">
                            @foreach ($route->ordered_stops as $stop)
                                <li>
                                    {{ $stop->StopName }}
                                    @if ($loop->first)<span class="muted">Origin{{ $stop->Street ? ' · '.$stop->Street : '' }}</span>
                                    @elseif ($loop->last)<span class="muted">Destination{{ $stop->Street ? ' · '.$stop->Street : '' }}</span>
                                    @elseif ($stop->Street)<span class="muted">{{ $stop->Street }}</span>@endif
                                </li>
                            @endforeach
                        </ol>
                    </div>
                </div>

                <div class="sticky">
                    @include('partials.route-map', ['stops' => $route->stop_names, 'label' => $route->code.' route map'])
                    <p class="map-note">Route diagram is illustrative and not to scale.</p>
                </div>
            </div>

            <div id="departures" style="margin-top:48px;">
                <div class="section-head">
                    <div>
                        <h2 style="font-size:1.8rem;">Today's Departures</h2>
                        <p>Scheduled times for {{ $today->format('l, d M') }}.</p>
                    </div>
                    <a href="{{ route('departures', ['route' => $route->RouteID]) }}" class="btn btn-outline">All departures</a>
                </div>
                @include('public.partials.departures-table', ['departures' => $departures])
            </div>
        </div>
    </section>
@endsection
