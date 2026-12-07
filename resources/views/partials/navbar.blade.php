@php
    $links = [
        ['route' => 'home', 'label' => 'Home', 'match' => 'home'],
        ['route' => 'services', 'label' => 'Services', 'match' => 'services'],
        ['route' => 'routes.index', 'label' => 'Routes', 'match' => 'routes.*'],
        ['route' => 'departures', 'label' => 'Departures', 'match' => 'departures'],
        ['route' => 'about', 'label' => 'About', 'match' => 'about'],
        ['route' => 'contact', 'label' => 'Contact', 'match' => 'contact'],
    ];
@endphp
<header class="navbar">
    <div class="container">
        @include('partials.brand')

        <input type="checkbox" id="nav-toggle" class="nav-toggle-input">
        <label for="nav-toggle" class="nav-toggle" aria-label="Toggle navigation">
            @include('partials.icon', ['name' => 'menu'])
        </label>

        <div class="nav-menu">
            <ul class="nav-links">
                @foreach ($links as $link)
                    <li>
                        <a href="{{ route($link['route']) }}" @class(['active' => request()->routeIs($link['match'])])>
                            {{ $link['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>

            <div class="nav-actions">
                @auth
                    <a href="{{ route(auth()->user()->homeRoute()) }}" class="btn btn-outline btn-sm">Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-primary btn-sm">Log Out</button>
                    </form>
                @else
                    <a href="{{ route('register') }}" class="btn btn-outline btn-sm">Register</a>
                    <a href="{{ route('login') }}" class="btn btn-primary btn-sm">Sign In</a>
                @endauth
            </div>
        </div>
    </div>
</header>
