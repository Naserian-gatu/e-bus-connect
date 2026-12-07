<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-about">
                @include('partials.brand')
                <p>Making electric bus travel in Kenya easy to discover. Explore routes, departures and services. No account needed.</p>
            </div>
            <div>
                <h4>Explore</h4>
                <ul>
                    <li><a href="{{ route('services') }}">Services</a></li>
                    <li><a href="{{ route('routes.index') }}">Routes</a></li>
                    <li><a href="{{ route('departures') }}">Departures</a></li>
                </ul>
            </div>
            <div>
                <h4>Company</h4>
                <ul>
                    <li><a href="{{ route('about') }}">About Us</a></li>
                    <li><a href="{{ route('contact') }}">Contact</a></li>
                </ul>
            </div>
            <div>
                <h4>Account</h4>
                <ul>
                    @auth
                        <li><a href="{{ route('user.dashboard') }}">Dashboard</a></li>
                        <li><a href="{{ route('user.saved-routes') }}">Saved Routes</a></li>
                    @else
                        <li><a href="{{ route('login') }}">Sign In</a></li>
                        <li><a href="{{ route('register') }}">Create Account</a></li>
                    @endauth
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <span>&copy; {{ date('Y') }} eBus Kenya. All rights reserved.</span>
            <span>Schedules are published timetables and may change.</span>
        </div>
    </div>
</footer>
