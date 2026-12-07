@extends('layouts.admin')

@section('title', 'Manage Routes')

@section('content')
    <div class="dash-header">
        <div>
            <h1>Routes &amp; Stops</h1>
            <p>Create and manage routes and their stops.</p>
        </div>
    </div>

    <details class="panel" @if ($errors->any()) open @endif>
        <summary>Add a new route <span class="plus">@include('partials.icon', ['name' => 'plus'])</span></summary>
        <div class="panel-body">
            <form method="POST" action="{{ url('/admin/routes') }}">
                @csrf
                <div class="form-grid">
                    <div class="form-group">
                        <label for="RouteName">Route Name</label>
                        <input class="input" id="RouteName" name="RouteName" placeholder="CBD – Karen" value="{{ old('RouteName') }}" maxlength="100">
                    </div>
                    <div class="form-group">
                        <label for="OperatorID">Operator</label>
                        <select class="select" id="OperatorID" name="OperatorID" required>
                            @foreach ($operators as $op)
                                <option value="{{ $op->OperatorID }}" @selected(old('OperatorID') == $op->OperatorID)>{{ $op->OperatorName }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="Status">Status</label>
                        <select class="select" id="Status" name="Status">
                            @foreach (\App\Models\BusRoute::STATUSES as $s)
                                <option @selected(old('Status') === $s)>{{ $s }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="StartStopID">Origin</label>
                        <select class="select" id="StartStopID" name="StartStopID" required>
                            @foreach ($stops as $stop)
                                <option value="{{ $stop->StopID }}" @selected(old('StartStopID') == $stop->StopID)>{{ $stop->StopName }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="EndStopID">Destination</label>
                        <select class="select" id="EndStopID" name="EndStopID" required>
                            @foreach ($stops as $stop)
                                <option value="{{ $stop->StopID }}" @selected(old('EndStopID') == $stop->StopID)>{{ $stop->StopName }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group span-3">
                        <label for="stop_ids">Intermediate Stops <span class="text-muted">(hold Ctrl to select several, in travel order)</span></label>
                        <select class="select" id="stop_ids" name="stop_ids[]" multiple size="6" style="background-image:none;">
                            @foreach ($stops as $stop)
                                <option value="{{ $stop->StopID }}" @selected(in_array($stop->StopID, old('stop_ids', [])))>{{ $stop->StopName }}{{ $stop->Street ? ' · '.$stop->Street : '' }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <button class="btn btn-primary" type="submit">Save Route</button>
            </form>
        </div>
    </details>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr><th>Code</th><th>Route</th><th>Operator</th><th>Stops</th><th>Departures</th><th>Status</th><th class="right">Actions</th></tr>
            </thead>
            <tbody>
                @forelse ($routes as $route)
                    <tr>
                        <td><span class="badge">{{ $route->code }}</span></td>
                        <td>
                            <div class="route-cell">{{ $route->label }}</div>
                            @if ($route->RouteName)<div class="text-muted small">{{ $route->RouteName }}</div>@endif
                        </td>
                        <td>{{ $route->operator->OperatorName ?? '—' }}</td>
                        <td title="{{ implode(' → ', $route->stop_names) }}">{{ count($route->stop_names) }}</td>
                        <td>{{ $route->schedules->count() }}</td>
                        <td>@include('partials.status', ['status' => $route->Status])</td>
                        <td>@include('admin.partials.row-actions', ['id' => $route->RouteID, 'base' => 'admin/routes'])</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-muted" style="text-align:center;padding:36px;">No routes yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
