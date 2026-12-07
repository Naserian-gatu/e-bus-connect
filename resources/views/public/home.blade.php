@extends('layouts.app')

@section('title', 'Home')

@section('content')
    {{-- Hero --}}
    <section class="hero">
        <div class="container">
            <div>
                <span class="hero-eyebrow">@include('partials.icon', ['name' => 'bolt']) Electric mobility for Kenya</span>
                <h1>Electric Buses.<br><span class="text-accent">A Greener</span> Kenya.</h1>
                <p class="lead">Discover routes, check departures, and travel sustainably across Kenya with clean, quiet electric buses.</p>
                <div class="hero-actions">
                    <a href="{{ route('routes.index') }}" class="btn btn-primary btn-lg">
                        Explore Routes @include('partials.icon', ['name' => 'arrow-right'])
                    </a>
                    <a href="{{ route('departures') }}" class="btn btn-outline btn-lg">View Departures</a>
                </div>
            </div>
            <div class="hero-visual">
                <img src="{{ asset('images/ebus.svg') }}" alt="Electric bus" width="660" height="270">
            </div>
        </div>
    </section>

    {{-- Journey search --}}
    <div class="container">
        <form class="search-card" action="{{ route('routes.index') }}" method="GET" role="search">
            <div class="search-field">
                @include('partials.icon', ['name' => 'pin'])
                <div style="flex:1">
                    <label for="from">From</label>
                    <input id="from" name="from" type="text" placeholder="Enter your location" autocomplete="off">
                </div>
            </div>
            <div class="search-field">
                @include('partials.icon', ['name' => 'flag'])
                <div style="flex:1">
                    <label for="to">To</label>
                    <input id="to" name="to" type="text" placeholder="Enter destination" autocomplete="off">
                </div>
            </div>
            <button type="submit" class="btn btn-primary">
                @include('partials.icon', ['name' => 'search']) Search
            </button>
        </form>

        <div class="feature-strip">
            @foreach ([
                ['leaf', 'Zero Emissions', 'Clean air for our cities'],
                ['smart', 'Smart Travel', 'Plan trips in seconds'],
                ['globe', 'Wide Coverage', 'Routes across Nairobi'],
                ['shield', 'Safe & Reliable', 'Trusted operators'],
            ] as [$icon, $title, $text])
                <div class="feature-item">
                    <span class="icon-wrap round">@include('partials.icon', ['name' => $icon])</span>
                    <div><strong>{{ $title }}</strong><span>{{ $text }}</span></div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Featured services --}}
    <section class="section">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="eyebrow">What we offer</span>
                    <h2>Our Services</h2>
                    <p>More than a ride. A better journey.</p>
                </div>
                <a href="{{ route('services') }}" class="btn btn-outline">All services @include('partials.icon', ['name' => 'arrow-right'])</a>
            </div>
            <div class="grid grid-3">
                @foreach ($services as $service)
                    <article class="card card-hover service-card">
                        <span class="icon-wrap">@include('partials.icon', ['name' => $service->Icon])</span>
                        <h3>{{ $service->Title }}</h3>
                        <p>{{ $service->Description }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Popular routes --}}
    <section class="section section-alt">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="eyebrow">Popular</span>
                    <h2>Available Routes</h2>
                    <p>Find your perfect route.</p>
                </div>
                <a href="{{ route('routes.index') }}" class="btn btn-outline">View all routes @include('partials.icon', ['name' => 'arrow-right'])</a>
            </div>
            @if ($routes->isNotEmpty())
                <div class="split">
                    <div class="route-list">
                        @foreach ($routes as $route)
                            @include('public.partials.route-item', ['route' => $route])
                        @endforeach
                    </div>
                    @include('partials.route-map', ['stops' => $routes->first()->stop_names, 'label' => $routes->first()->code.' · '.$routes->first()->label])
                </div>
            @else
                <p class="text-muted">Routes will appear here once they are added.</p>
            @endif
        </div>
    </section>

    {{-- Why electric --}}
    <section class="section">
        <div class="container">
            <div class="banner">
                <div class="banner-text">
                    <span class="eyebrow">Why electric?</span>
                    <h2>Travel Better.<br>Travel Greener.</h2>
                    <p>Electric buses produce no tailpipe emissions, run quietly through busy streets and cost less to operate, making cleaner public transport possible for every Kenyan.</p>
                    <a href="{{ route('about') }}" class="btn btn-primary">Learn more</a>
                </div>
                <img src="{{ asset('images/ebus.svg') }}" alt="" aria-hidden="true">
            </div>
        </div>
    </section>

    {{-- CTA --}}
    @guest
        <section class="section-sm">
            <div class="container">
                <div class="cta">
                    <div>
                        <h2>Save your favourite routes</h2>
                        <p>Create a free account to keep your daily routes one tap away.</p>
                    </div>
                    <div style="display:flex;gap:12px;flex-wrap:wrap;">
                        <a href="{{ route('register') }}" class="btn btn-primary btn-lg">Create Account</a>
                        <a href="{{ route('login') }}" class="btn btn-outline btn-lg">Sign In</a>
                    </div>
                </div>
            </div>
        </section>
    @endguest
@endsection
