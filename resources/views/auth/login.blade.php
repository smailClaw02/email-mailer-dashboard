@extends('layouts.app')

@section('title', 'Login - MailerOps')

@section('content')
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-logo">
            <div class="brand-icon" style="margin: 0 auto 0.75rem auto; width: 48px; height: 48px; font-size: 1.5rem;">⚡</div>
            <h2 style="font-weight: 800; font-size: 1.5rem;">Welcome Back</h2>
            <p style="color: var(--text-muted); font-size: 0.875rem;">Sign in to manage your email mailer resources</p>
        </div>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email', 'admin@example.com') }}" required autofocus placeholder="admin@example.com">
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <input type="password" id="password" name="password" class="form-control" value="password" required placeholder="••••••••">
            </div>

            <div class="form-group" style="display: flex; align-items: center; justify-content: space-between;">
                <label style="font-size: 0.85rem; display: flex; align-items: center; gap: 0.4rem; cursor: pointer; color: var(--text-muted);">
                    <input type="checkbox" name="remember" checked> Remember me
                </label>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 0.5rem; padding: 0.75rem;">
                Sign In to Dashboard →
            </button>
        </form>

        <div style="margin-top: 1.5rem; text-align: center; font-size: 0.85rem; color: var(--text-muted);">
            Don't have an account? <a href="{{ route('register') }}" style="font-weight: 600;">Create one here</a>
        </div>
    </div>
</div>
@endsection
