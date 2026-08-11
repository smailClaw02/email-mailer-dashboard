<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Email Mailer Operations Dashboard')</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;700&display=swap" rel="stylesheet">
    
    <!-- Custom Design System -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <nav class="navbar">
        <div class="navbar-inner">
            <a href="{{ route('dashboard') }}" class="brand-logo">
                <div class="brand-icon">⚡</div>
                <span>MailerOps</span>
            </a>

            @auth
            <ul class="nav-links">
                <li>
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        📊 Dashboard
                    </a>
                </li>
                <li>
                    <a href="{{ route('isps.index') }}" class="nav-link {{ request()->routeIs('isps.*') ? 'active' : '' }}">
                        🌐 ISPs
                    </a>
                </li>
                <li>
                    <a href="{{ route('resources.index') }}" class="nav-link {{ request()->routeIs('resources.*') ? 'active' : '' }}">
                        📦 Resources
                    </a>
                </li>
            </ul>

            <div class="nav-actions">
                <button type="button" class="theme-btn" id="theme-toggle-btn" title="Toggle Theme">🌙</button>

                <div style="font-size: 0.85rem; font-weight: 600; color: var(--text-muted);">
                    👤 {{ Auth::user()->name }}
                </div>

                <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                    @csrf
                    <button type="submit" class="btn btn-secondary btn-sm">Logout</button>
                </form>
            </div>
            @else
            <div class="nav-actions">
                <button type="button" class="theme-btn" id="theme-toggle-btn" title="Toggle Theme">🌙</button>
                <a href="{{ route('login') }}" class="btn btn-secondary btn-sm">Login</a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Register</a>
            </div>
            @endauth
        </div>
    </nav>

    <main class="main-container">
        @if (session('success'))
            <div class="alert alert-success">
                <span>✅ {{ session('success') }}</span>
                <button type="button" style="background:none; border:none; color:inherit; cursor:pointer;" onclick="this.parentElement.remove()">✕</button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <div>
                    <strong>⚠️ Please check the form errors below:</strong>
                    <ul style="margin-left: 1.2rem; margin-top: 0.25rem;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                <button type="button" style="background:none; border:none; color:inherit; cursor:pointer;" onclick="this.parentElement.remove()">✕</button>
            </div>
        @endif

        @yield('content')
    </main>

    <footer style="text-align: center; padding: 2rem 1rem; border-top: 1px solid var(--border-color); font-size: 0.85rem; color: var(--text-muted); margin-top: auto;">
        <p>&copy; {{ date('Y') }} Email Mailer Resource & Operations Dashboard. Built for high-deliverability ops.</p>
    </footer>

    <!-- App JS -->
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
