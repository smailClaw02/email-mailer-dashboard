@extends('layouts.app')

@section('title', 'Resource Details: ' . $resource->title . ' - MailerOps')

@section('content')
<div class="page-header">
    <div class="page-title">
        <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.25rem;">
            <span class="badge badge-{{ $resource->type }}">
                {{ strtoupper(str_replace('_', ' ', $resource->type)) }}
            </span>
            <span style="font-family: var(--font-mono); font-weight: 700; color: var(--primary);">
                Version v{{ $resource->version }}
            </span>
        </div>
        <h1>{{ $resource->title }}</h1>
        <p>
            Associated ISP: 
            <a href="{{ route('isps.show', $resource->isp) }}" style="font-weight: 700;">
                {{ $resource->isp->country->flag_emoji ?? '' }} {{ $resource->isp->name }} ({{ $resource->isp->country->name ?? '' }})
            </a>
        </p>
    </div>
    <div style="display: flex; gap: 0.5rem;">
        <button type="button" class="btn btn-primary copy-action-btn" data-copy-text="{{ $resource->content }}">📋 Copy Content</button>
        <a href="{{ route('resources.edit', $resource) }}" class="btn btn-secondary">✏️ Edit Resource</a>
        <a href="{{ route('resources.index') }}" class="btn btn-secondary">← Back to Repository</a>
    </div>
</div>

<!-- Active Resource Content Display -->
<div class="card-panel">
    <div class="card-header">
        <div class="card-title">
            <span>📄 Active Resource Content (v{{ $resource->version }})</span>
        </div>
        <div style="display: flex; align-items: center; gap: 0.5rem;">
            @if ($resource->tags)
                @foreach ($resource->tag_array as $t)
                    <span class="tag-pill">#{{ $t }}</span>
                @endforeach
            @endif
            <span class="badge {{ $resource->is_active ? 'badge-active' : 'badge-inactive' }}">
                {{ $resource->is_active ? '● Active' : '○ Inactive' }}
            </span>
        </div>
    </div>

    <div class="code-preview" id="active-content-box">
        <button class="copy-btn copy-action-btn" data-target-id="active-content-text">Copy</button>
        <div id="active-content-text">{{ $resource->content }}</div>
    </div>
</div>

<!-- Audit Trail & Version History -->
<div class="card-panel">
    <div class="card-header">
        <div class="card-title">
            <span>📜 Version Audit Trail & Rollback History</span>
        </div>
        <span style="font-size: 0.85rem; color: var(--text-muted);">Total Snapshots: {{ $resource->histories->count() }}</span>
    </div>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Version</th>
                    <th>Changed By</th>
                    <th>Date & Time</th>
                    <th>Content Snapshot Preview</th>
                    <th style="text-align: right;">Rollback Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($resource->histories as $history)
                <tr style="{{ $history->version === $resource->version ? 'background: var(--primary-light);' : '' }}">
                    <td>
                        <span style="font-family: var(--font-mono); font-weight: 800;">v{{ $history->version }}</span>
                        @if ($history->version === $resource->version)
                            <span class="badge badge-active" style="font-size: 0.65rem; margin-left: 0.3rem;">CURRENT</span>
                        @endif
                    </td>
                    <td>
                        <span style="font-weight: 600;">👤 {{ $history->changed_by ?? 'Operator' }}</span>
                    </td>
                    <td style="font-size: 0.85rem; color: var(--text-muted);">
                        {{ $history->created_at->format('M d, Y H:i:s') }}
                    </td>
                    <td>
                        <div style="font-family: var(--font-mono); font-size: 0.775rem; max-width: 320px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; color: var(--text-muted);">
                            {{ Str::limit($history->content, 65) }}
                        </div>
                    </td>
                    <td style="text-align: right;">
                        @if ($history->version !== $resource->version)
                            <form method="POST" action="{{ route('resources.rollback', [$resource, $history]) }}" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-secondary btn-sm" onclick="return confirm('Rollback content from version v{{ $history->version }} to create new version v{{ $resource->version + 1 }}?')">
                                    ↩️ Rollback to v{{ $history->version }}
                                </button>
                            </form>
                        @else
                            <span style="font-size: 0.8rem; color: var(--text-muted); font-style: italic;">Active Version</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
