@extends('layouts.app')

@section('title', 'Edit ISP: ' . $isp->name . ' - MailerOps')

@section('content')
<div class="page-header">
    <div class="page-title">
        <h1>Edit ISP: {{ $isp->name }}</h1>
        <p>Update ISP profile information, target country, or status.</p>
    </div>
    <a href="{{ route('isps.show', $isp) }}" class="btn btn-secondary">← Back to ISP Details</a>
</div>

<div class="card-panel" style="max-width: 700px; margin: 0 auto;">
    <form method="POST" action="{{ route('isps.update', $isp) }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="country_id" class="form-label">Target Country *</label>
            <select id="country_id" name="country_id" class="form-control" required>
                @foreach ($countries as $c)
                    <option value="{{ $c->id }}" {{ old('country_id', $isp->country_id) == $c->id ? 'selected' : '' }}>
                        {{ $c->flag_emoji }} {{ $c->name }} ({{ $c->iso_code }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="name" class="form-label">ISP Name *</label>
            <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $isp->name) }}" required>
        </div>

        <div class="form-group">
            <label for="website" class="form-label">Website URL</label>
            <input type="url" id="website" name="website" class="form-control" value="{{ old('website', $isp->website) }}">
        </div>

        <div class="form-group">
            <label for="description" class="form-label">Description & Technical Notes</label>
            <textarea id="description" name="description" class="form-control" rows="4">{{ old('description', $isp->description) }}</textarea>
        </div>

        <div class="form-group">
            <label style="font-size: 0.9rem; display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $isp->is_active) ? 'checked' : '' }}>
                Set ISP as Active
            </label>
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
            <button type="submit" class="btn btn-primary">Update ISP →</button>
            <a href="{{ route('isps.show', $isp) }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
