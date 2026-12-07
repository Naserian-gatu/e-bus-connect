@php
    $area = $area ?? 'admin';
    $items = $area === 'admin'
        ? [
            ['route' => 'admin.dashboard', 'icon' => 'grid', 'label' => 'Dashboard'],
            ['route' => 'admin.buses', 'icon' => 'bus', 'label' => 'Buses'],
            ['route' => 'admin.routes', 'icon' => 'route', 'label' => 'Routes & Stops'],
            ['route' => 'admin.departures', 'icon' => 'clock', 'label' => 'Departures'],
            ['route' => 'admin.services', 'icon' => 'leaf', 'label' => 'Services'],
            ['route' => 'admin.users', 'icon' => 'users', 'label' => 'Users'],
        ]
        : [
            ['route' => 'user.dashboard', 'icon' => 'grid', 'label' => 'Dashboard'],
            ['route' => 'user.saved-routes', 'icon' => 'bookmark', 'label' => 'Saved Routes'],
            ['route' => 'user.bookings', 'icon' => 'ticket', 'label' => 'Booking History'],
            ['route' => 'profile', 'icon' => 'user', 'label' => 'Profile'],
        ];
@endphp
<aside class="sidebar">
    <div class="sidebar-label">{{ $area === 'admin' ? 'Administration' : 'My Account' }}</div>
    <nav>
        @foreach ($items as $item)
            <a href="{{ route($item['route']) }}" @class(['active' => request()->routeIs($item['route'])])>
                @include('partials.icon', ['name' => $item['icon']])
                {{ $item['label'] }}
            </a>
        @endforeach
        <hr>
        <a href="{{ route('routes.index') }}">@include('partials.icon', ['name' => 'route']) Browse Routes</a>
        <a href="{{ route('departures') }}">@include('partials.icon', ['name' => 'calendar']) Departures</a>
        <a href="{{ route('home') }}">@include('partials.icon', ['name' => 'home']) Public Site</a>
    </nav>
</aside>
