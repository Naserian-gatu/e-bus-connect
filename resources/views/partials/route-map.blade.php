{{-- Stylised route diagram (not a geographic map). Expects $stops (array of stop names), optional $label. --}}
@php
    $stops = array_values($stops ?? []);
    $n = max(count($stops), 2);
    $last = count($stops) - 1;
    $points = [];
    foreach ($stops as $i => $name) {
        $t = $i / ($n - 1);
        $points[] = [
            'x' => round(70 + $t * 460),
            'y' => round(300 - $t * 220 + sin($t * M_PI * 2) * 38),
            'name' => $name,
        ];
    }
    $path = collect($points)->map(fn ($p, $i) => ($i ? 'L' : 'M').$p['x'].' '.$p['y'])->implode(' ');
    $uid = 'rm'.substr(md5(implode('|', $stops)), 0, 8);
@endphp
<div class="map-panel">
    <svg viewBox="0 0 600 380" role="img" aria-label="Route diagram from {{ $stops[0] ?? '' }} to {{ $stops[$last] ?? '' }}">
        <defs>
            <pattern id="{{ $uid }}-grid" width="40" height="40" patternUnits="userSpaceOnUse">
                <path d="M40 0H0V40" fill="none" stroke="#221e18" stroke-width="1"/>
            </pattern>
            <filter id="{{ $uid }}-glow" x="-20%" y="-20%" width="140%" height="140%">
                <feGaussianBlur stdDeviation="5"/>
            </filter>
        </defs>
        <rect width="600" height="380" fill="#15130f"/>
        <rect width="600" height="380" fill="url(#{{ $uid }}-grid)"/>

        {{-- decorative streets --}}
        <g stroke="#2a251d" stroke-width="10" fill="none" stroke-linecap="round">
            <path d="M-10 120 Q200 90 320 160 T620 140"/>
            <path d="M120 -10 Q160 180 90 390"/>
            <path d="M-10 300 Q300 250 610 330"/>
            <path d="M420 -10 Q380 200 470 390"/>
        </g>
        <g stroke="#201c16" stroke-width="5" fill="none">
            <path d="M-10 60 L610 40"/><path d="M250 -10 L230 390"/><path d="M-10 220 L610 240"/>
        </g>
        <path d="M40 360 Q70 330 110 345 L130 370 Z M480 20 Q540 10 570 50 L520 70 Z" fill="#1d2416"/>

        {{-- route line --}}
        <path d="{{ $path }}" stroke="#a8c43c" stroke-width="10" fill="none" stroke-linecap="round" stroke-linejoin="round" opacity=".35" filter="url(#{{ $uid }}-glow)"/>
        <path d="{{ $path }}" stroke="#a8c43c" stroke-width="5" fill="none" stroke-linecap="round" stroke-linejoin="round"/>

        @foreach ($points as $i => $p)
            @if ($i === 0 || $i === $last)
                @php
                    $w = strlen($p['name']) * 7.4 + 16;
                    $rx = $i === 0 ? $p['x'] + 14 : $p['x'] - 14 - $w;
                @endphp
                <circle cx="{{ $p['x'] }}" cy="{{ $p['y'] }}" r="11" fill="#a8c43c" stroke="#15130f" stroke-width="4"/>
                <rect x="{{ $rx }}" y="{{ $p['y'] - 32 }}" width="{{ $w }}" height="26" rx="6" fill="#0e0c09" stroke="#463e32"/>
                <text x="{{ $rx + $w / 2 }}" y="{{ $p['y'] - 14.5 }}" text-anchor="middle" font-family="Inter, sans-serif" font-size="12.5" font-weight="600" fill="#f3efe6">{{ $p['name'] }}</text>
            @else
                <circle cx="{{ $p['x'] }}" cy="{{ $p['y'] }}" r="6" fill="#15130f" stroke="#a8c43c" stroke-width="3">
                    <title>{{ $p['name'] }}</title>
                </circle>
            @endif
        @endforeach
    </svg>
    @isset($label)<span class="map-label">{{ $label }}</span>@endisset
</div>
