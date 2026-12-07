{{-- Dashboard shell used by the admin area and the registered-user area.
     Pass $area = 'user' from a view's @extends to show the user sidebar. --}}
@php
    $area = $area ?? 'admin';
    $userName = auth()->user()->name ?? ($area === 'admin' ? 'Administrator' : 'Guest');
    $initials = collect(explode(' ', $userName))->map(fn ($p) => mb_substr($p, 0, 1))->take(2)->implode('');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.head')
</head>
<body class="dash-body">
    <header class="dash-topbar">
        @include('partials.brand')
        <span class="badge" style="margin-left:6px;">{{ $area === 'admin' ? 'Admin' : 'Account' }}</span>
        <div class="spacer"></div>
        <div class="user-chip">
            <span class="name">{{ $userName }}</span>
            <span class="avatar">{{ strtoupper($initials) }}</span>
        </div>
        <form method="POST" action="{{ route('logout') }}" style="margin:0;">
            @csrf
            <button type="submit" class="btn btn-dark btn-sm" title="Log out">
                @include('partials.icon', ['name' => 'logout'])
                <span class="sr-only">Log out</span>
            </button>
        </form>
    </header>

    <div class="dash-shell">
        @include('partials.sidebar', ['area' => $area])

        <main class="dash-main" id="main">
            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif
            @yield('content')
        </main>
    </div>
</body>
</html>
