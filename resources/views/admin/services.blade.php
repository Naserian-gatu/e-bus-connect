@extends('layouts.admin')

@section('title', 'Manage Services')

@section('content')
    <div class="dash-header">
        <div>
            <h1>Services</h1>
            <p>Manage the passenger services shown on the public site.</p>
        </div>
    </div>

    <details class="panel" @if ($errors->any()) open @endif>
        <summary>Add a service <span class="plus">@include('partials.icon', ['name' => 'plus'])</span></summary>
        <div class="panel-body">
            <form method="POST" action="{{ url('/admin/services') }}">
                @csrf
                <div class="form-grid">
                    <div class="form-group">
                        <label for="Title">Title</label>
                        <input class="input" id="Title" name="Title" value="{{ old('Title') }}" required maxlength="100">
                    </div>
                    <div class="form-group">
                        <label for="Icon">Icon</label>
                        <select class="select" id="Icon" name="Icon">
                            @foreach (\App\Models\Service::ICONS as $i)
                                <option @selected(old('Icon') === $i)>{{ $i }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="SortOrder">Display Order</label>
                        <input class="input" type="number" min="0" id="SortOrder" name="SortOrder" value="{{ old('SortOrder', $services->count() + 1) }}">
                    </div>
                    <div class="form-group span-3">
                        <label for="Description">Description</label>
                        <textarea class="textarea" id="Description" name="Description" required maxlength="255">{{ old('Description') }}</textarea>
                    </div>
                </div>
                <button class="btn btn-primary" type="submit">Save Service</button>
            </form>
        </div>
    </details>

    <div class="grid grid-3">
        @forelse ($services as $service)
            <div class="card service-card">
                <div style="display:flex;justify-content:space-between;align-items:flex-start;">
                    <span class="icon-wrap">@include('partials.icon', ['name' => $service->Icon])</span>
                    @include('admin.partials.row-actions', ['id' => $service->ServiceID, 'base' => 'admin/services'])
                </div>
                <h3>{{ $service->Title }}</h3>
                <p>{{ $service->Description }}</p>
            </div>
        @empty
            <p class="text-muted">No services yet. Add one above.</p>
        @endforelse
    </div>
@endsection
