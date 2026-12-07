@extends('layouts.admin')

@section('title', 'Manage Users')

@section('content')
    <div class="dash-header">
        <div>
            <h1>Users</h1>
            <p>View and manage registered user accounts.</p>
        </div>
        <form method="GET" class="input-icon" style="min-width:260px;">
            @include('partials.icon', ['name' => 'search'])
            <input class="input" name="q" value="{{ request('q') }}" placeholder="Search name or email">
        </form>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr><th>Name</th><th>Email</th><th>Phone</th><th>Role</th><th>Joined</th><th class="right">Actions</th></tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td>
                            <div style="display:flex;align-items:center;gap:10px;">
                                <span class="avatar" style="width:32px;height:32px;font-size:.75rem;">{{ strtoupper(collect(explode(' ', $user->FullName))->map(fn ($p) => mb_substr($p, 0, 1))->take(2)->implode('')) }}</span>
                                <span class="route-cell">{{ $user->FullName }}</span>
                            </div>
                        </td>
                        <td class="text-muted">{{ $user->Email }}</td>
                        <td class="text-muted">{{ $user->Phone ?? '—' }}</td>
                        <td><span @class(['badge', 'badge-success' => $user->isAdmin()])>{{ $user->Role }}</span></td>
                        <td>{{ $user->CreatedAt?->format('d M Y') ?? '—' }}</td>
                        <td>@include('admin.partials.row-actions', ['id' => $user->UserID, 'base' => 'admin/users'])</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-muted" style="text-align:center;padding:36px;">
                        {{ request('q') ? 'No users match your search.' : 'No registered users yet.' }}
                    </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
