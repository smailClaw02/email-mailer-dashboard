@extends('layouts.app')

@section('title', 'Edit Resource: ' . $resource->title . ' - MailerOps')

@section('content')
<div class="page-header">
    <div class="page-title">
        <h1>Edit Resource: {{ $resource->title }}</h1>
        <p>Current Version: <strong style="color: var(--primary);">v{{ $resource->version }}</strong> • Updating content will auto-increment version history.</p>
    </div>
    <a href="{{ route('resources.show', $resource) }}" class="btn btn-secondary">← Back to Details</a>
</div>

<div class="card-panel" style="max-width: 800px; margin: 0 auto;">
    <form method="POST" action="{{ route('resources.update', $resource) }}">
        @csrf
        @method('PUT')

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            <div class="form-group">
                <label for="isp_id" class="form-label">Target ISP *</label>
                <select id="isp_id" name="isp_id" class="form-control" required>
                    @foreach ($isps as $isp)
                        <option value="{{ $isp->id }}" {{ old('isp_id', $resource->isp_id) == $isp->id ? 'selected' : '' }}>
                            {{ $isp->country->flag_emoji ?? '' }} {{ $isp->name }} ({{ $isp->country->name ?? '' }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="type" class="form-label">Resource Type *</label>
                <select id="type" name="type" class="form-control" required>
                    <option value="header" {{ old('type', $resource->type) === 'header' ? 'selected' : '' }}>Email Header</option>
                    <option value="body" {{ old('type', $resource->type) === 'body' ? 'selected' : '' }}>Email Body / Spintax Template</option>
                    <option value="return_path" {{ old('type', $resource->type) === 'return_path' ? 'selected' : '' }}>Return Path / Bounce Address</option>
                    <option value="note" {{ old('type', $resource->type) === 'note' ? 'selected' : '' }}>Behavior Note / Rule</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label for="title" class="form-label">Resource Title *</label>
            <input type="text" id="title" name="title" class="form-control" value="{{ old('title', $resource->title) }}" required>
        </div>

        <div class="form-group">
            <label for="tags" class="form-label">Tags (comma-separated)</label>
            <input type="text" id="tags" name="tags" class="form-control" value="{{ old('tags', $resource->tags) }}">
        </div>

        <div class="form-group">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.4rem;">
                <label for="content" class="form-label" style="margin-bottom: 0;">Resource Content *</label>
                <span style="font-size: 0.775rem; color: var(--text-muted);">Edits generate a new version snapshot</span>
            </div>
            <textarea id="content" name="content" class="form-control" rows="10" required>{{ old('content', $resource->content) }}</textarea>
        </div>

        <div class="form-group">
            <label style="font-size: 0.9rem; display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $resource->is_active) ? 'checked' : '' }}>
                Resource Active for Operations
            </label>
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
            <button type="submit" class="btn btn-primary">Update & Save Version →</button>
            <a href="{{ route('resources.show', $resource) }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
