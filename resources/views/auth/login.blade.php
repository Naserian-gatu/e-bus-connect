@extends('layouts.guest')

@section('title', 'Sign In')

@section('content')
    <div class="auth-card">
        <h1>Welcome Back!</h1>
        <p class="subtitle">Login to your account</p>

        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ url('/login') }}">
            @csrf
            <div class="form-group">
                <label for="email">Email Address</label>
                <div class="input-icon">
                    @include('partials.icon', ['name' => 'mail'])
                    <input class="input" type="email" id="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" required autofocus autocomplete="email">
                </div>
                @error('email')<div class="form-error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-icon">
                    @include('partials.icon', ['name' => 'lock'])
                    <input class="input" type="password" id="password" name="password" placeholder="••••••••" required autocomplete="current-password">
                </div>
                @error('password')<div class="form-error">{{ $message }}</div>@enderror
            </div>
            <div class="form-inline">
                <label class="checkbox"><input type="checkbox" name="remember"> Remember me</label>
                <a href="{{ route('password.request') }}" class="link">Forgot Password?</a>
            </div>
            <button type="submit" class="btn btn-primary btn-block btn-lg">Login</button>
        </form>

        <p class="foot">Don't have an account? <a href="{{ route('register') }}" class="link">Sign up</a></p>
    </div>
@endsection
