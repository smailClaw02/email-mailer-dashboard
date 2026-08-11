@extends('layouts.app')

@section('title', 'Dashboard - Email Mailer Operations')

@section('content')
<div class="page-header">
    <div class="page-title">
        <h1>Operations Control Dashboard</h1>
        <p>Real-time telemetry, email resources repository, and global ISP deliverability stats.</p>
    </div>
</div>

<!-- Quick Actions Launcher Bar -->
<div class="quick-actions-bar">
    <div class="quick-actions-title">
        <span>⚡ Quick Action Launcher:</span>
    </div>
    <div class="quick-buttons">
        <a href="{{ route('resources.create', ['type' => 'header']) }}" class="btn btn-primary btn-sm">+ Add Header</a>
        <a href="{{ route('resources.create', ['type' => 'body']) }}" class="btn btn-secondary btn-sm">+ Add Body</a>
        <a href="{{ route('resources.create', ['type' => 'return_path']) }}" class="btn btn-secondary btn-sm">+ Add Return Path</a>
        <a href="{{ route('resources.create', ['type' => 'note']) }}" class="btn btn-secondary btn-sm">+ Add Behavior Note</a>
        <a href="{{ route('isps.create') }}" class="btn btn-secondary btn-sm">+ Add New ISP</a>
    </div>
</div>

<!-- Key Stat Counters Grid -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-info">
            <div class="stat-label">Countries</div>
            <div class="stat-value">{{ $stats['countries_count'] }}</div>
        </div>
        <div class="stat-icon-wrapper stat-icon-sky">🌐</div>
    </div>

    <div class="stat-card">
        <div class="stat-info">
            <div class="stat-label">ISPs Tracked</div>
            <div class="stat-value">{{ $stats['isps_count'] }} <span style="font-size: 0.85rem; font-weight: normal; color: var(--accent-emerald);">({{ $stats['active_isps_count'] }} Active)</span></div>
        </div>
        <div class="stat-icon-wrapper stat-icon-indigo">📡</div>
    </div>

    <div class="stat-card">
        <div class="stat-info">
            <div class="stat-label">Total Resources</div>
            <div class="stat-value">{{ $stats['resources_count'] }}</div>
        </div>
        <div class="stat-icon-wrapper stat-icon-emerald">📦</div>
    </div>

    <div class="stat-card">
        <div class="stat-info">
            <div class="stat-label">Headers / Bodies</div>
            <div class="stat-value">{{ $stats['headers_count'] }} / {{ $stats['bodies_count'] }}</div>
        </div>
        <div class="stat-icon-wrapper stat-icon-purple">✉️</div>
    </div>
</div>

<!-- World Clock & Sending Peak Windows -->
<div class="card-panel">
    <div class="card-header">
        <div class="card-title">
            <span>🕒 Global ISP Local Clocks & Sending Peak Windows</span>
        </div>
        <span style="font-size: 0.85rem; color: var(--text-muted);">Auto-updating live telemetry</span>
    </div>

    <div class="clock-grid">
        @foreach ($countries as $c)
        <div class="clock-card">
            <div class="clock-flag">{{ $c->flag_emoji }}</div>
            <div class="clock-country">{{ $c->name }} ({{ $c->iso_code }})</div>
            <div class="clock-time live-clock" data-timezone="{{ $c->timezone }}">{{ $c->current_time_formatted }}</div>
            <div>
                @if ($c->is_peak)
                    <span class="peak-badge peak">🔥 PEAK SENDING ({{ $c->peak_start_hour }}h - {{ $c->peak_end_hour }}h)</span>
                @else
                    <span class="peak-badge off-peak">🌙 OFF-PEAK</span>
                @endif
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- Spintax Parser & Tester Tool -->
<div class="card-panel">
    <div class="card-header">
        <div class="card-title">
            <span>🎲 Live Spintax Variation Generator & Tester</span>
        </div>
        <span style="font-size: 0.85rem; color: var(--text-muted);">Test email subject and body variations before sending</span>
    </div>

    <div class="spintax-box">
        <div>
            <div class="form-group">
                <label class="form-label" for="spintax-input">Enter Spintax Input Template:</label>
                <textarea id="spintax-input" class="form-control" placeholder="{Hi|Hello|Greetings} {Friend|Customer|Valued Member}, {welcome to our newsletter|thanks for joining}!">{Hi|Hello|Hey there} {Friend|Partner|Subscriber}, {thank you for checking|we appreciate your interest in} our deliverability updates.</textarea>
            </div>
            <button id="spintax-generate-btn" type="button" class="btn btn-primary" style="width: 100%;">
                🎲 Generate 4 Variations
            </button>
        </div>

        <div>
            <div class="form-label">Parsed Variations Output:</div>
            <div id="spintax-output-container">
                <div class="code-preview" style="color: var(--text-muted); font-style: italic;">
                    Click "Generate Variations" on the left to test random spintax combinations in real time...
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Resources & Top ISPs Grid -->
<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem;">
    <!-- Recent Resources -->
    <div class="card-panel" style="margin-bottom: 0;">
        <div class="card-header">
            <div class="card-title">
                <span>⚡ Recently Added/Updated Resources</span>
            </div>
            <a href="{{ route('resources.index') }}" class="btn btn-secondary btn-sm">View All Resources →</a>
        </div>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Type</th>
                        <th>Title</th>
                        <th>ISP / Country</th>
                        <th>Version</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentResources as $res)
                    <tr>
                        <td>
                            <span class="badge badge-{{ $res->type }}">
                                {{ strtoupper(str_replace('_', ' ', $res->type)) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('resources.show', $res) }}" style="font-weight: 600;">
                                {{ $res->title }}
                            </a>
                        </td>
                        <td>
                            {{ $res->isp->country->flag_emoji ?? '' }} {{ $res->isp->name ?? 'N/A' }}
                        </td>
                        <td>
                            <span style="font-family: var(--font-mono); font-weight: 700;">v{{ $res->version }}</span>
                        </td>
                        <td>
                            <div style="display: flex; gap: 0.35rem;">
                                <a href="{{ route('resources.show', $res) }}" class="btn btn-secondary btn-sm btn-icon" title="View Details">👁️</a>
                                <button type="button" class="btn btn-secondary btn-sm btn-icon copy-action-btn" data-copy-text="{{ $res->content }}" title="Copy Content">📋</button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="text-align: center; color: var(--text-muted); padding: 2rem;">No resources found yet. Click "Add Header" above to create one.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Top ISPs Overview -->
    <div class="card-panel" style="margin-bottom: 0;">
        <div class="card-header">
            <div class="card-title">
                <span>📡 Top ISPs</span>
            </div>
            <a href="{{ route('isps.index') }}" class="btn btn-secondary btn-sm">All ISPs</a>
        </div>

        <div style="display: flex; flex-direction: column; gap: 0.75rem;">
            @foreach ($topISPs as $isp)
            <div style="display: flex; align-items: center; justify-content: space-between; padding: 0.75rem; background: var(--bg-body); border-radius: var(--radius-md); border: 1px solid var(--border-color);">
                <div>
                    <div style="font-weight: 700; font-size: 0.9rem;">
                        {{ $isp->country->flag_emoji }} {{ $isp->name }}
                    </div>
                    <div style="font-size: 0.75rem; color: var(--text-muted);">
                        {{ $isp->country->name }}
                    </div>
                </div>
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <span class="badge badge-header" style="font-size: 0.7rem;">
                        {{ $isp->resources_count }} Resources
                    </span>
                    <a href="{{ route('isps.show', $isp) }}" class="btn btn-secondary btn-sm btn-icon">→</a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
