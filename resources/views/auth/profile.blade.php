@extends('layouts.admin', ['area' => $user->isAdmin() ? 'admin' : 'user'])

@section('title', 'Profile')

@section('content')
    <div class="dash-header">
        <div>
            <h1>My Profile</h1>
            <p>View and update your personal information.</p>
        </div>
    </div>

    <div class="grid grid-2" style="align-items:start;">
        <div class="card">
            <div class="card-title"><h3>Personal Information</h3><span class="badge">{{ $user->Role }}</span></div>
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PATCH')
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input class="input" id="name" name="name" value="{{ old('name', $user->FullName) }}" required maxlength="100" autocomplete="name">
                    @error('name')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input class="input" type="email" id="email" name="email" value="{{ old('email', $user->Email) }}" required maxlength="100" autocomplete="email">
                    @error('email')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label for="phone">Phone <span class="text-muted">(optional)</span></label>
                    <input class="input" type="tel" id="phone" name="phone" value="{{ old('phone', $user->Phone) }}" maxlength="20" placeholder="+254 7XX XXX XXX" autocomplete="tel">
                    @error('phone')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <p class="text-muted small">Member since {{ $user->CreatedAt?->format('d M Y') ?? '—' }}</p>
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </form>
        </div>

        <div class="card">
            <div class="card-title"><h3>Change Password</h3></div>
            <form method="POST" action="{{ route('profile.password') }}">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="current_password">Current Password</label>
                    <input class="input" type="password" id="current_password" name="current_password" autocomplete="current-password" required>
                    @error('current_password', 'password')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label for="password">New Password</label>
                    <input class="input" type="password" id="password" name="password" autocomplete="new-password" required>
                    @error('password', 'password')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label for="password_confirmation">Confirm New Password</label>
                    <input class="input" type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" required>
                </div>
                <button type="submit" class="btn btn-outline">Update Password</button>
            </form>
        </div>
    </div>
@endsection
