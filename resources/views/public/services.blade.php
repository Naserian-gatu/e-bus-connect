@extends('layouts.app')

@section('title', 'Our Services')

@section('content')
    <section class="page-header">
        <div class="container">
            <span class="eyebrow">Services</span>
            <h1>Our Services</h1>
            <p>More than a ride. A better journey.</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="grid grid-3">
                @forelse ($services as $service)
                    <article class="card card-hover service-card">
                        <span class="icon-wrap">@include('partials.icon', ['name' => $service->Icon])</span>
                        <h3>{{ $service->Title }}</h3>
                        <p>{{ $service->Description }}</p>
                    </article>
                @empty
                    <p class="text-muted">Service information will be published soon.</p>
                @endforelse
            </div>
        </div>
    </section>

    <section class="section" style="padding-top:0;">
        <div class="container">
            <div class="banner">
                <div class="banner-text">
                    <h2>Travel Better.<br><span class="text-accent">Travel Greener.</span></h2>
                    <p>Every trip on an electric bus helps cut emissions and noise in our cities.</p>
                    <a href="{{ route('routes.index') }}" class="btn btn-primary">Find a route @include('partials.icon', ['name' => 'arrow-right'])</a>
                </div>
                <img src="{{ asset('images/ebus.svg') }}" alt="" aria-hidden="true">
            </div>
        </div>
    </section>

    <section class="section section-alt">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="eyebrow">Passenger information</span>
                    <h2>Travel policies</h2>
                    <p>What to know before you board.</p>
                </div>
            </div>
            <div class="grid grid-3">
                <div class="card">
                    <div class="card-title"><h3>Accessibility</h3><span class="icon-wrap">@include('partials.icon', ['name' => 'accessible'])</span></div>
                    <p>Low-floor entry and priority seating are available on accessible buses. Ask the crew for boarding assistance.</p>
                </div>
                <div class="card">
                    <div class="card-title"><h3>Luggage</h3><span class="icon-wrap">@include('partials.icon', ['name' => 'luggage'])</span></div>
                    <p>One small bag per passenger travels free. Large items may be limited during peak hours.</p>
                </div>
                <div class="card">
                    <div class="card-title"><h3>Fares &amp; Payment</h3><span class="icon-wrap">@include('partials.icon', ['name' => 'wallet'])</span></div>
                    <p>Fixed fares are listed for every route. Check route details for the current fare before travelling.</p>
                </div>
            </div>
        </div>
    </section>
@endsection
