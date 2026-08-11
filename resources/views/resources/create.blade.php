@extends('layouts.app')

@section('title', 'Add New Resource - MailerOps')

@section('content')
<div class="page-header">
    <div class="page-title">
        <h1>Add New Mailer Resource</h1>
        <p>Create a header, body, return path, or behavior note for a specific ISP.</p>
    </div>
    <a href="{{ route('resources.index') }}" class="btn btn-secondary">← Back to Resources</a>
</div>

<div class="card-panel" style="max-width: 800px; margin: 0 auto;">
    <form method="POST" action="{{ route('resources.store') }}">
        @csrf

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            <div class="form-group">
                <label for="isp_id" class="form-label">Target ISP *</label>
                <select id="isp_id" name="isp_id" class="form-control" required>
                    <option value="">-- Select Target ISP --</option>
                    @foreach ($isps as $isp)
                        <option value="{{ $isp->id }}" {{ old('isp_id', $selectedIspId) == $isp->id ? 'selected' : '' }}>
                            {{ $isp->country->flag_emoji ?? '' }} {{ $isp->name }} ({{ $isp->country->name ?? '' }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="type" class="form-label">Resource Type *</label>
                <select id="type" name="type" class="form-control" required>
                    <option value="">-- Select Type --</option>
                    <option value="header" {{ old('type', $selectedType) === 'header' ? 'selected' : '' }}>Email Header</option>
                    <option value="body" {{ old('type', $selectedType) === 'body' ? 'selected' : '' }}>Email Body / Spintax Template</option>
                    <option value="return_path" {{ old('type', $selectedType) === 'return_path' ? 'selected' : '' }}>Return Path / Bounce Address</option>
                    <option value="note" {{ old('type', $selectedType) === 'note' ? 'selected' : '' }}>Behavior Note / Rule</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label for="title" class="form-label">Resource Title *</label>
            <input type="text" id="title" name="title" class="form-control" value="{{ old('title') }}" required placeholder="e.g. Gmail High-Deliverability Inbox Header">
        </div>

        <div class="form-group">
            <label for="tags" class="form-label">Tags (comma-separated)</label>
            <input type="text" id="tags" name="tags" class="form-control" value="{{ old('tags') }}" placeholder="e.g. warmup, inbox, dkim, spintax">
        </div>

        <div class="form-group">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.4rem;">
                <label for="content" class="form-label" style="margin-bottom: 0;">Resource Content *</label>
                <span style="font-size: 0.775rem; color: var(--text-muted);">Supports Spintax <code>{OptionA|OptionB}</code></span>
            </div>
            <textarea id="content" name="content" class="form-control" rows="8" required placeholder="Enter content, headers, body template, or notes here...">{{ old('content') }}</textarea>
        </div>

        <div class="form-group">
            <label style="font-size: 0.9rem; display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', '1') ? 'checked' : '' }}>
                Resource Active for Operations
            </label>
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
            <button type="submit" class="btn btn-primary">Create Resource (v1) →</button>
            <a href="{{ route('resources.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
