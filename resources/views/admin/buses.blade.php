@extends('layouts.admin')

@section('title', 'Manage Buses')

@section('content')
    <div class="dash-header">
        <div>
            <h1>Buses</h1>
            <p>Add, edit and remove electric bus information.</p>
        </div>
    </div>

    <details class="panel" @if ($errors->any()) open @endif>
        <summary>Add a new bus <span class="plus">@include('partials.icon', ['name' => 'plus'])</span></summary>
        <div class="panel-body">
            <form method="POST" action="{{ url('/admin/buses') }}">
                @csrf
                <div class="form-grid">
                    <div class="form-group">
                        <label for="PlateNumber">Plate Number</label>
                        <input class="input" id="PlateNumber" name="PlateNumber" placeholder="KDE 123E" value="{{ old('PlateNumber') }}" required maxlength="20">
                    </div>
                    <div class="form-group">
                        <label for="OperatorID">Operator</label>
                        <select class="select" id="OperatorID" name="OperatorID">
                            <option value="">— None —</option>
                            @foreach ($operators as $op)
                                <option value="{{ $op->OperatorID }}" @selected(old('OperatorID') == $op->OperatorID)>{{ $op->OperatorName }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="Capacity">Capacity (passengers)</label>
                        <input class="input" type="number" min="1" id="Capacity" name="Capacity" value="{{ old('Capacity') }}" required>
                    </div>
                    <div class="form-group">
                        <label for="Status">Operational Status</label>
                        <select class="select" id="Status" name="Status">
                            @foreach (\App\Models\Bus::STATUSES as $s)
                                <option @selected(old('Status') === $s)>{{ $s }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <button class="btn btn-primary" type="submit">Save Bus</button>
            </form>
        </div>
    </details>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr><th>ID</th><th>Plate Number</th><th>Operator</th><th>Capacity</th><th>Status</th><th class="right">Actions</th></tr>
            </thead>
            <tbody>
                @forelse ($buses as $bus)
                    <tr>
                        <td class="text-muted">{{ $bus->BusID }}</td>
                        <td class="route-cell">{{ $bus->PlateNumber }}</td>
                        <td>{{ $bus->operator->OperatorName ?? '—' }}</td>
                        <td>{{ $bus->Capacity ? $bus->Capacity.' passengers' : '—' }}</td>
                        <td>@include('partials.status', ['status' => $bus->Status])</td>
                        <td>@include('admin.partials.row-actions', ['id' => $bus->BusID, 'base' => 'admin/buses'])</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-muted" style="text-align:center;padding:36px;">No buses yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
