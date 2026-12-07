@php
    $variant = match ($status) {
        'Operating', 'Scheduled', 'On Time', 'Active', 'In Service' => 'badge-success',
        'Delayed', 'Charging', 'Maintenance' => 'badge-warning',
        'Suspended', 'Not Operating', 'Cancelled', 'Out of Service' => 'badge-danger',
        default => '',
    };
@endphp
<span class="badge {{ $variant }}">{{ $status ?? 'Unknown' }}</span>
