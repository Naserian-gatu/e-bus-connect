@extends('layouts.app')

@section('title', 'About Us')

@section('content')
    <section class="section">
        <div class="container">
            <div class="grid grid-2" style="align-items:center;gap:48px;">
                <div>
                    <span class="eyebrow">About us</span>
                    <h1 style="font-size:clamp(2.2rem,4.5vw,3.4rem);">About Us</h1>
                    <p style="font-size:1.08rem;">We are committed to providing clean, efficient and reliable electric bus services across Kenya.</p>
                    <p>eBus Kenya brings together information about electric bus operators, routes, stops, fares and schedules in one place, so that every passenger can plan a journey with confidence, without needing an account.</p>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-lg" style="margin-top:8px;">Get Started @include('partials.icon', ['name' => 'arrow-right'])</a>
                </div>
                <div class="about-visual">
                    <img src="{{ asset('images/ebus.svg') }}" alt="Electric bus">
                </div>
            </div>
        </div>
    </section>

    <section class="section section-alt">
        <div class="container">
            <div class="grid grid-3">
                <div class="card">
                    <span class="icon-wrap">@include('partials.icon', ['name' => 'flag'])</span>
                    <h3 style="margin-top:18px;">Our Mission</h3>
                    <p>To make electric public transport easy to discover and use for every passenger in Kenya.</p>
                </div>
                <div class="card">
                    <span class="icon-wrap">@include('partials.icon', ['name' => 'eye'])</span>
                    <h3 style="margin-top:18px;">Our Vision</h3>
                    <p>Cleaner, quieter cities where zero-emission buses are the first choice for daily travel.</p>
                </div>
                <div class="card">
                    <span class="icon-wrap">@include('partials.icon', ['name' => 'leaf'])</span>
                    <h3 style="margin-top:18px;">Electric Mobility in Kenya</h3>
                    <p>With abundant renewable power on the grid, electric buses let Kenya cut transport emissions while lowering running costs.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="stats-row">
                <div><div class="num">6+</div><div class="lbl">Electric routes</div></div>
                <div><div class="num">40+</div><div class="lbl">Stops covered</div></div>
                <div><div class="num">0g</div><div class="lbl">Tailpipe emissions</div></div>
                <div><div class="num">24/7</div><div class="lbl">Online information</div></div>
            </div>
        </div>
    </section>
@endsection
