@extends('layouts.guest')

@section('title', 'Create Account')

@section('content')
    <div class="auth-split">
        <div class="auth-visual">
            <img src="{{ asset('images/ebus.svg') }}" alt="" aria-hidden="true">
            <h2>Travel smarter.</h2>
            <p>Save your daily routes and check departures in one place.</p>
        </div>

        <div class="auth-card">
            <h1>Create Account</h1>
            <p class="subtitle">Join us for a better journey.</p>

            <form method="POST" action="{{ url('/register') }}">
                @csrf
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <div class="input-icon">
                        @include('partials.icon', ['name' => 'user'])
                        <input class="input" id="name" name="name" value="{{ old('name') }}" placeholder="Jane Wanjiku" required autofocus autocomplete="name">
                    </div>
                    @error('name')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <div class="input-icon">
                        @include('partials.icon', ['name' => 'mail'])
                        <input class="input" type="email" id="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" required autocomplete="email">
                    </div>
                    @error('email')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input class="input" type="password" id="password" name="password" required autocomplete="new-password">
                        @error('password')<div class="form-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label for="password_confirmation">Confirm Password</label>
                        <input class="input" type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary btn-block btn-lg">Create Account</button>
            </form>

            <p class="foot">Already have an account? <a href="{{ route('login') }}" class="link">Login</a></p>
        </div>
    </div>
@endsection
