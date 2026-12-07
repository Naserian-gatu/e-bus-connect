@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
    <div class="dash-header">
        <div>
            <h1>Dashboard</h1>
            <p>Overview of buses, routes, departures and users.</p>
        </div>
        <a href="{{ route('admin.departures') }}" class="btn btn-primary">@include('partials.icon', ['name' => 'plus']) New Departure</a>
    </div>

    <div class="grid grid-4" style="margin-bottom:28px;">
        @foreach ([
            ['bus', $stats['buses'], 'Electric buses', 'admin.buses'],
            ['route', $stats['routes'], 'Routes', 'admin.routes'],
            ['clock', $stats['departures'], 'Departures today', 'admin.departures'],
            ['users', $stats['users'], 'Registered users', 'admin.users'],
        ] as [$icon, $num, $label, $link])
            <a href="{{ route($link) }}" class="card card-hover stat-card">
                <span class="icon-wrap">@include('partials.icon', ['name' => $icon])</span>
                <div><div class="num">{{ $num }}</div><div class="lbl">{{ $label }}</div></div>
            </a>
        @endforeach
    </div>

    <div class="card-title">
        <h3>Next Departures</h3>
        <a href="{{ route('admin.departures') }}" class="link small">Manage</a>
    </div>
    @include('public.partials.departures-table', ['departures' => $departures])

    <h3 style="margin:32px 0 14px;">Manage</h3>
    <div class="grid grid-3">
        @foreach ([
            ['admin.buses', 'bus', 'Buses', 'Add, edit and remove fleet information'],
            ['admin.routes', 'route', 'Routes & Stops', 'Create routes and order their stops'],
            ['admin.services', 'leaf', 'Services', 'Update passenger service information'],
        ] as [$link, $icon, $title, $text])
            <a href="{{ route($link) }}" class="quick-action">
                <span class="icon-wrap">@include('partials.icon', ['name' => $icon])</span>
                <div><strong>{{ $title }}</strong><br><span>{{ $text }}</span></div>
            </a>
        @endforeach
    </div>
@endsection
