@extends('layouts.admin')

@section('title', 'Manage Departures')

@section('content')
    <div class="dash-header">
        <div>
            <h1>Departures</h1>
            <p>Create and update bus departure schedules.</p>
        </div>
    </div>

    <details class="panel" @if ($errors->any()) open @endif>
        <summary>Schedule a departure <span class="plus">@include('partials.icon', ['name' => 'plus'])</span></summary>
        <div class="panel-body">
            <form method="POST" action="{{ url('/admin/departures') }}">
                @csrf
                <div class="form-grid">
                    <div class="form-group span-2">
                        <label for="RouteID">Route</label>
                        <select class="select" id="RouteID" name="RouteID" required>
                            @foreach ($routes as $r)
                                <option value="{{ $r->RouteID }}" @selected(old('RouteID') == $r->RouteID)>{{ $r->code }} · {{ $r->label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="BusID">Bus</label>
                        <select class="select" id="BusID" name="BusID" required>
                            @foreach ($buses as $b)
                                <option value="{{ $b->BusID }}" @selected(old('BusID') == $b->BusID)>{{ $b->PlateNumber }}{{ $b->Status !== 'Active' ? ' ('.$b->Status.')' : '' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="DepartureTime">Departure Time</label>
                        <input class="input" type="time" id="DepartureTime" name="DepartureTime" value="{{ old('DepartureTime') }}" required>
                    </div>
                    <div class="form-group">
                        <label for="ArrivalTime">Expected Arrival</label>
                        <input class="input" type="time" id="ArrivalTime" name="ArrivalTime" value="{{ old('ArrivalTime') }}">
                    </div>
                    <div class="form-group">
                        <label for="DaysOfOperation">Days of Operation</label>
                        <input class="input" id="DaysOfOperation" name="DaysOfOperation" list="day-presets" placeholder="Daily, Mon-Fri, Sat,Sun…" value="{{ old('DaysOfOperation', 'Daily') }}" maxlength="50">
                        <datalist id="day-presets">
                            <option value="Daily"><option value="Mon-Fri"><option value="Mon-Sat"><option value="Sat,Sun">
                        </datalist>
                    </div>
                </div>
                <button class="btn btn-primary" type="submit">Save Departure</button>
            </form>
        </div>
    </details>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr><th>Route</th><th>Bus</th><th>Days</th><th>Departure</th><th>Arrival</th><th>Status</th><th class="right">Actions</th></tr>
            </thead>
            <tbody>
                @forelse ($departures as $d)
                    <tr>
                        <td class="route-cell">{{ $d->route->label }}</td>
                        <td class="text-muted">{{ $d->bus->PlateNumber ?? '—' }}</td>
                        <td>{{ $d->DaysOfOperation ?: 'Daily' }}</td>
                        <td class="time">{{ $d->departs_at?->format('H:i') ?? '—' }}</td>
                        <td class="time">{{ $d->arrives_at?->format('H:i') ?? '—' }}</td>
                        <td>@include('partials.status', ['status' => $d->service_status])</td>
                        <td>@include('admin.partials.row-actions', ['id' => $d->ScheduleID, 'base' => 'admin/departures'])</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-muted" style="text-align:center;padding:36px;">No departures scheduled yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
