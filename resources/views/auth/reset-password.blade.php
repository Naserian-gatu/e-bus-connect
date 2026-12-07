@extends('layouts.guest')

@section('title', 'Reset Password')

@section('content')
    <div class="auth-card">
        <div class="icon-wrap round" style="margin:0 auto 18px;width:58px;height:58px;">@include('partials.icon', ['name' => 'lock'])</div>
        <h1>Reset Password</h1>
        <p class="subtitle">Choose a new password for your account.</p>

        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <div class="form-group">
                <label for="email">Email Address</label>
                <input class="input" type="email" id="email" name="email" value="{{ old('email', $email) }}" required autocomplete="email">
                @error('email')<div class="form-error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="password">New Password</label>
                <input class="input" type="password" id="password" name="password" required autofocus autocomplete="new-password">
                @error('password')<div class="form-error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="password_confirmation">Confirm New Password</label>
                <input class="input" type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password">
            </div>
            <button type="submit" class="btn btn-primary btn-block btn-lg">Reset Password</button>
        </form>
    </div>
@endsection
