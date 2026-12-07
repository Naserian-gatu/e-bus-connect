@extends('layouts.guest')

@section('title', 'Forgot Password')

@section('content')
    <div class="auth-card">
        <div class="icon-wrap round" style="margin:0 auto 18px;width:58px;height:58px;">@include('partials.icon', ['name' => 'lock'])</div>
        <h1>Forgot Password?</h1>
        <p class="subtitle">Enter your email and we'll send you a link to reset your password.</p>

        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            <div class="form-group">
                <label for="email">Email Address</label>
                <div class="input-icon">
                    @include('partials.icon', ['name' => 'mail'])
                    <input class="input" type="email" id="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" required autofocus>
                </div>
                @error('email')<div class="form-error">{{ $message }}</div>@enderror
            </div>
            <button type="submit" class="btn btn-primary btn-block btn-lg">Send Reset Link</button>
        </form>

        <p class="foot"><a href="{{ route('login') }}" class="link">← Back to login</a></p>
    </div>
@endsection
