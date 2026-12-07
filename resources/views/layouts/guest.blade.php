<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.head')
</head>
<body class="auth-body">
    <div class="auth-top">
        <div class="container" style="display:flex;align-items:center;justify-content:space-between;gap:12px;">
            @include('partials.brand')
            <a href="{{ route('home') }}" class="btn btn-outline btn-sm">
                @include('partials.icon', ['name' => 'arrow-left']) Back to site
            </a>
        </div>
    </div>

    <main class="auth-wrap">
        @yield('content')
    </main>
</body>
</html>
