@extends('layouts.app')

@section('title', 'Resources Repository - MailerOps')

@section('content')
<div class="page-header">
    <div class="page-title">
        <h1>Email Mailer Resources Repository</h1>
        <p>Centralized database of headers, bodies, return paths, and notes with Spintax and version tracking.</p>
    </div>
    <div style="display: flex; gap: 0.5rem;">
        <a href="{{ route('resources.export', request()->query()) }}" class="btn btn-secondary" title="Export matching resources as JSON">📥 Export JSON</a>
        <a href="{{ route('resources.export', array_merge(request()->query(), ['format' => 'csv'])) }}" class="btn btn-secondary" title="Export matching resources as CSV">📊 Export CSV</a>
        <a href="{{ route('resources.create') }}" class="btn btn-primary">+ Add New Resource</a>
    </div>
</div>

<!-- Filter Bar -->
<form method="GET" action="{{ route('resources.index') }}" class="filter-bar">
    <div class="filter-group">
        <input type="text" name="search" class="form-control" style="width: 220px;" placeholder="Search title, content, or tag..." value="{{ request('search') }}">

        <select name="isp_id" class="form-control" style="width: 180px;">
            <option value="">All ISPs</option>
            @foreach ($isps as $isp)
                <option value="{{ $isp->id }}" {{ request('isp_id') == $isp->id ? 'selected' : '' }}>
                    {{ $isp->country->flag_emoji ?? '' }} {{ $isp->name }}
                </option>
            @endforeach
        </select>

        <select name="type" class="form-control" style="width: 160px;">
            <option value="">All Types</option>
            @foreach ($resourceTypes as $tKey => $tLabel)
                <option value="{{ $tKey }}" {{ request('type') === $tKey ? 'selected' : '' }}>
                    {{ $tLabel }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="btn btn-secondary">Filter</button>

        @if (request()->hasAny(['search', 'isp_id', 'type', 'tag']))
            <a href="{{ route('resources.index') }}" class="btn btn-secondary" style="color: var(--accent-rose);">Reset Filters</a>
        @endif
    </div>

    <!-- Active Tag Filters Pill Bar -->
    @if (count($uniqueTags))
    <div style="width: 100%; margin-top: 0.5rem; pt: 0.5rem; border-top: 1px dashed var(--border-color); display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap;">
        <span style="font-size: 0.775rem; font-weight: 700; color: var(--text-muted);">Quick Tag Filter:</span>
        @foreach ($uniqueTags as $tagItem)
            <a href="{{ route('resources.index', array_merge(request()->query(), ['tag' => $tagItem])) }}" 
               class="tag-pill {{ request('tag') === $tagItem ? 'active' : '' }}" 
               style="{{ request('tag') === $tagItem ? 'background: var(--primary); color: #fff; border-color: var(--primary);' : '' }}">
                #{{ $tagItem }}
            </a>
        @endforeach
    </div>
    @endif
</form>

<!-- Resources Repository Table -->
<div class="card-panel">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Type</th>
                    <th>Title & Tags</th>
                    <th>ISP / Country</th>
                    <th>Version</th>
                    <th>Content Preview</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($resources as $res)
                <tr>
                    <td>
                        <span class="badge badge-{{ $res->type }}">
                            {{ strtoupper(str_replace('_', ' ', $res->type)) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('resources.show', $res) }}" style="font-weight: 700; font-size: 0.95rem;">
                            {{ $res->title }}
                        </a>
                        @if ($res->tags)
                            <div style="margin-top: 0.25rem;">
                                @foreach ($res->tag_array as $t)
                                    <span class="tag-pill">#{{ $t }}</span>
                                @endforeach
                            </div>
                        @endif
                    </td>
                    <td>
                        <span style="font-weight: 600;">
                            {{ $res->isp->country->flag_emoji ?? '' }} {{ $res->isp->name ?? 'N/A' }}
                        </span>
                    </td>
                    <td>
                        <span style="font-family: var(--font-mono); font-weight: 700; color: var(--primary);">v{{ $res->version }}</span>
                    </td>
                    <td>
                        <div style="font-family: var(--font-mono); font-size: 0.775rem; color: var(--text-muted); max-width: 280px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            {{ Str::limit($res->content, 60) }}
                        </div>
                    </td>
                    <td style="text-align: right;">
                        <div style="display: inline-flex; gap: 0.35rem;">
                            <button type="button" class="btn btn-secondary btn-sm copy-action-btn" data-copy-text="{{ $res->content }}" title="1-Click Copy Content">📋 Copy</button>
                            <a href="{{ route('resources.show', $res) }}" class="btn btn-secondary btn-sm">View</a>
                            <a href="{{ route('resources.edit', $res) }}" class="btn btn-secondary btn-sm">Edit</a>
                            <form method="POST" action="{{ route('resources.destroy', $res) }}" class="confirm-delete-form" data-entity="Resource '{{ $res->title }}'" style="display: inline;">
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
                        No resources found matching the criteria. <a href="{{ route('resources.create') }}">Add a new resource now</a>.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrapper">
        {{ $resources->links() }}
    </div>
</div>
@endsection
