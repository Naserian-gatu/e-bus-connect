{{-- Expects $route (App\Models\BusRoute loaded with BusRoute::DISPLAY_WITH) --}}
<a href="{{ route('routes.show', $route->RouteID) }}" class="route-item">
    <span class="route-code">{{ $route->code }}</span>
    <div>
        <h3>{{ $route->origin }} <span class="arrow">→</span> {{ $route->destination }}</h3>
        <p>
            @if (count($route->intermediate_stop_names))
                Via {{ implode(', ', $route->intermediate_stop_names) }}
            @else
                {{ $route->RouteName ?? 'Direct service' }}
            @endif
        </p>
        <div class="route-meta">
            @if ($route->duration)
                <span>@include('partials.icon', ['name' => 'clock']) {{ $route->duration }} min</span>
            @endif
            <span>@include('partials.icon', ['name' => 'pin']) {{ count($route->stop_names) }} stops</span>
            @if ($route->fare_from)
                <span>@include('partials.icon', ['name' => 'wallet']) From KSh {{ number_format($route->fare_from) }}</span>
            @endif
            @if ($route->Status !== 'Operating')
                @include('partials.status', ['status' => $route->Status])
            @endif
        </div>
    </div>
    <span class="chev">@include('partials.icon', ['name' => 'chevron-right'])</span>
</a>
