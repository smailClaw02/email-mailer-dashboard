@extends('layouts.app')

@section('title', 'Add New ISP - MailerOps')

@section('content')
<div class="page-header">
    <div class="page-title">
        <h1>Add New Internet Service Provider (ISP)</h1>
        <p>Register a new target ISP profile associated with a specific country.</p>
    </div>
    <a href="{{ route('isps.index') }}" class="btn btn-secondary">← Back to ISPs</a>
</div>

<div class="card-panel" style="max-width: 700px; margin: 0 auto;">
    <form method="POST" action="{{ route('isps.store') }}">
        @csrf

        <div class="form-group">
            <label for="country_id" class="form-label">Target Country *</label>
            <select id="country_id" name="country_id" class="form-control" required>
                <option value="">-- Select Country --</option>
                @foreach ($countries as $c)
                    <option value="{{ $c->id }}" {{ old('country_id') == $c->id ? 'selected' : '' }}>
                        {{ $c->flag_emoji }} {{ $c->name }} ({{ $c->iso_code }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="name" class="form-label">ISP Name *</label>
            <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" required placeholder="e.g. Gmail, Yahoo Mail, SFR, GMX.de">
        </div>

        <div class="form-group">
            <label for="website" class="form-label">Postmaster / Portal Website URL</label>
            <input type="url" id="website" name="website" class="form-control" value="{{ old('website') }}" placeholder="https://gmail.com/postmaster">
        </div>

        <div class="form-group">
            <label for="description" class="form-label">Description & Technical Notes</label>
            <textarea id="description" name="description" class="form-control" rows="4" placeholder="Enter key filtering notes, reputation rules, or postmaster links...">{{ old('description') }}</textarea>
        </div>

        <div class="form-group">
            <label style="font-size: 0.9rem; display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', '1') ? 'checked' : '' }}>
                Set ISP as Active for Mailer Operations
            </label>
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
            <button type="submit" class="btn btn-primary">Create ISP →</button>
            <a href="{{ route('isps.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
