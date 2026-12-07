{{-- Expects $departures (collection of App\Models\Schedule with route.startStop, route.endStop, bus) --}}
<div class="table-wrap">
    <table class="table">
        <thead>
            <tr>
                <th>Route</th>
                <th>Departure Time</th>
                <th>Arrival Time</th>
                <th>Bus</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($departures as $d)
                <tr>
                    <td class="route-cell"><a href="{{ route('routes.show', $d->RouteID) }}">{{ $d->route->label }}</a></td>
                    <td class="time">{{ $d->departs_at?->format('h:i A') ?? '—' }}</td>
                    <td class="time">{{ $d->arrives_at?->format('h:i A') ?? '—' }}</td>
                    <td class="text-muted">{{ $d->bus->PlateNumber ?? '—' }}</td>
                    <td>@include('partials.status', ['status' => $d->service_status])</td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-muted" style="text-align:center;padding:36px;">No departures found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
