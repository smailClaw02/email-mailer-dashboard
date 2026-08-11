@extends('layouts.app')

@section('title', 'ISP Details: ' . $isp->name . ' - MailerOps')

@section('content')
<div class="page-header">
    <div class="page-title">
        <h1>ISP Profile: {{ $isp->country->flag_emoji }} {{ $isp->name }}</h1>
        <p>{{ $isp->country->name }} ({{ $isp->country->iso_code }}) • Timezone: {{ $isp->country->timezone }}</p>
    </div>
    <div style="display: flex; gap: 0.5rem;">
        <a href="{{ route('resources.create', ['isp_id' => $isp->id]) }}" class="btn btn-primary">+ Add Resource for {{ $isp->name }}</a>
        <a href="{{ route('isps.edit', $isp) }}" class="btn btn-secondary">Edit ISP</a>
        <a href="{{ route('isps.index') }}" class="btn btn-secondary">← Back to List</a>
    </div>
</div>

<!-- ISP Metadata Header Panel -->
<div class="card-panel">
    <div style="display: flex; align-items: flex-start; justify-content: space-between; flex-wrap: wrap; gap: 1rem;">
        <div>
            <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.5rem;">
                <h2 style="font-size: 1.4rem; font-weight: 800;">{{ $isp->name }}</h2>
                <span class="badge {{ $isp->is_active ? 'badge-active' : 'badge-inactive' }}">
                    {{ $isp->is_active ? '● Active' : '○ Inactive' }}
                </span>
            </div>

            @if ($isp->website)
                <div style="margin-bottom: 0.75rem;">
                    <a href="{{ $isp->website }}" target="_blank" style="font-family: var(--font-mono); font-size: 0.9rem;">
                        🔗 {{ $isp->website }}
                    </a>
                </div>
            @endif

            @if ($isp->description)
                <p style="color: var(--text-muted); font-size: 0.95rem; max-width: 800px; line-height: 1.6;">
                    {{ $isp->description }}
                </p>
            @endif
        </div>

        <div style="text-align: right;">
            <div style="font-size: 0.8rem; color: var(--text-muted); text-transform: uppercase; font-weight: 700;">Total Mailer Resources</div>
            <div style="font-size: 2.2rem; font-weight: 800; color: var(--primary);">{{ $isp->resources->count() }}</div>
        </div>
    </div>
</div>

<!-- Resource Collections Grouped by Type -->
<h3 style="margin-bottom: 1rem; font-size: 1.25rem; font-weight: 800;">Email Resources Repository</h3>

@php
    $typesMap = [
        'header' => '✉️ Email Headers',
        'body' => '📝 Email Bodies & Templates',
        'return_path' => '↩️ Return Paths & Bounce Rules',
        'note' => '💡 Behavior Notes & Tips',
    ];
@endphp

@foreach ($typesMap as $typeKey => $typeTitle)
    @php
        $items = $resourcesGrouped->get($typeKey, collect());
    @endphp

    <div class="card-panel">
        <div class="card-header">
            <div class="card-title">
                <span>{{ $typeTitle }}</span>
                <span class="badge badge-{{ $typeKey }}">{{ $items->count() }}</span>
            </div>
            <a href="{{ route('resources.create', ['isp_id' => $isp->id, 'type' => $typeKey]) }}" class="btn btn-secondary btn-sm">
                + Add {{ ucfirst(str_replace('_', ' ', $typeKey)) }}
            </a>
        </div>

        @if ($items->count())
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 1rem;">
                @foreach ($items as $res)
                <div style="background: var(--bg-body); border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 1rem; position: relative;">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.5rem;">
                        <a href="{{ route('resources.show', $res) }}" style="font-weight: 700; font-size: 0.95rem;">
                            {{ $res->title }}
                        </a>
                        <span style="font-family: var(--font-mono); font-size: 0.75rem; font-weight: 700; color: var(--text-muted);">
                            v{{ $res->version }}
                        </span>
                    </div>

                    @if ($res->tags)
                        <div style="margin-bottom: 0.5rem;">
                            @foreach ($res->tag_array as $t)
                                <span class="tag-pill">#{{ $t }}</span>
                            @endforeach
                        </div>
                    @endif

                    <div class="code-preview" style="font-size: 0.775rem; max-height: 100px; overflow: hidden; margin-bottom: 0.75rem;">
                        <button class="copy-btn copy-action-btn" data-copy-text="{{ $res->content }}">Copy</button>
                        {{ Str::limit($res->content, 120) }}
                    </div>

                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span style="font-size: 0.75rem; color: var(--text-muted);">Updated {{ $res->updated_at->diffForHumans() }}</span>
                        <a href="{{ route('resources.show', $res) }}" class="btn btn-secondary btn-sm">Manage / History →</a>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div style="color: var(--text-muted); font-size: 0.9rem; font-style: italic; padding: 0.5rem 0;">
                No {{ strtolower(str_replace('_', ' ', $typeKey)) }} resources created for this ISP yet.
            </div>
        @endif
    </div>
@endforeach
@endsection
