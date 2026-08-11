@extends('layouts.app')

@section('title', 'ISPs Directory - MailerOps')

@section('content')
<div class="page-header">
    <div class="page-title">
        <h1>Internet Service Providers (ISPs) Directory</h1>
        <p>Manage ISP deliverability profiles, target countries, and resource mappings.</p>
    </div>
    <a href="{{ route('isps.create') }}" class="btn btn-primary">+ Add New ISP</a>
</div>

<!-- Filter Bar -->
<form method="GET" action="{{ route('isps.index') }}" class="filter-bar">
    <div class="filter-group">
        <input type="text" name="search" class="form-control" style="width: 220px;" placeholder="Search ISP name or description..." value="{{ request('search') }}">

        <select name="country_id" class="form-control" style="width: 180px;">
            <option value="">All Countries</option>
            @foreach ($countries as $c)
                <option value="{{ $c->id }}" {{ request('country_id') == $c->id ? 'selected' : '' }}>
                    {{ $c->flag_emoji }} {{ $c->name }}
                </option>
            @endforeach
        </select>

        <select name="status" class="form-control" style="width: 140px;">
            <option value="">All Statuses</option>
            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active Only</option>
            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive Only</option>
        </select>

        <button type="submit" class="btn btn-secondary">Filter</button>
        @if (request()->hasAny(['search', 'country_id', 'status']))
            <a href="{{ route('isps.index') }}" class="btn btn-secondary" style="color: var(--accent-rose);">Reset</a>
        @endif
    </div>
</form>

<!-- ISPs Data Table -->
<div class="card-panel">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ISP Name</th>
                    <th>Country</th>
                    <th>Website</th>
                    <th>Resources Count</th>
                    <th>Status</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($isps as $isp)
                <tr>
                    <td>
                        <a href="{{ route('isps.show', $isp) }}" style="font-weight: 700; font-size: 1rem;">
                            {{ $isp->name }}
                        </a>
                        @if ($isp->description)
                            <div style="font-size: 0.775rem; color: var(--text-muted); margin-top: 0.2rem; max-width: 350px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                {{ $isp->description }}
                            </div>
                        @endif
                    </td>
                    <td>
                        <span style="font-weight: 600;">{{ $isp->country->flag_emoji }} {{ $isp->country->name }}</span>
                        <span style="font-size: 0.75rem; color: var(--text-muted);">({{ $isp->country->iso_code }})</span>
                    </td>
                    <td>
                        @if ($isp->website)
                            <a href="{{ $isp->website }}" target="_blank" style="font-size: 0.825rem; font-family: var(--font-mono);">
                                🔗 {{ parse_url($isp->website, PHP_URL_HOST) ?? $isp->website }}
                            </a>
                        @else
                            <span style="color: var(--text-muted); font-size: 0.8rem;">—</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge badge-header">
                            📦 {{ $isp->resources_count }} Resources
                        </span>
                    </td>
                    <td>
                        <form method="POST" action="{{ route('isps.toggle-status', $isp) }}" style="display: inline;">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="badge {{ $isp->is_active ? 'badge-active' : 'badge-inactive' }}" style="border: none; cursor: pointer;" title="Click to toggle status">
                                {{ $isp->is_active ? '● Active' : '○ Inactive' }}
                            </button>
                        </form>
                    </td>
                    <td style="text-align: right;">
                        <div style="display: inline-flex; gap: 0.35rem;">
                            <a href="{{ route('isps.show', $isp) }}" class="btn btn-secondary btn-sm" title="View Details & Resources">View</a>
                            <a href="{{ route('isps.edit', $isp) }}" class="btn btn-secondary btn-sm" title="Edit Details">Edit</a>
                            <form method="POST" action="{{ route('isps.destroy', $isp) }}" class="confirm-delete-form" data-entity="ISP '{{ $isp->name }}'" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align: center; color: var(--text-muted); padding: 2.5rem;">
                        No ISPs found matching your search. <a href="{{ route('isps.create') }}">Add a new ISP now</a>.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrapper">
        {{ $isps->links() }}
    </div>
</div>
@endsection
