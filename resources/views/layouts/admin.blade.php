<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>@yield('title', 'Dashboard') — Thamrin Jaya CMS</title>
    <link rel="icon" href="{{ asset('images/logo.webp') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin-body">
    <a href="#main" class="skip-link">Langsung ke konten</a>
    <aside class="admin-sidebar">
        <div class="admin-sidebar-brand">
            <x-brand/>
        </div>
        <span class="eyebrow">CONTENT MANAGEMENT</span>
        <nav aria-label="Menu admin">
            <a href="{{ route('admin.dashboard') }}" @class(['active' => request()->routeIs('admin.dashboard', 'admin.companies.*', 'admin.content.*')])>
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
                <span>Dashboard & unit bisnis</span>
            </a>
            <a href="{{ route('admin.services.index') }}" @class(['active' => request()->routeIs('admin.services.*')])>
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 2 2 7l10 5 10-5-10-5Z"/><path d="m2 17 10 5 10-5"/><path d="m2 12 10 5 10-5"/></svg>
                <span>Layanan & perusahaan</span>
            </a>
            <a href="{{ route('admin.sites.index') }}" @class(['active' => request()->routeIs('admin.sites.*')])>
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M2 12h20"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10Z"/></svg>
                <span>Situs & branding</span>
            </a>
            <a href="{{ route('admin.inbox.index') }}" @class(['active' => request()->routeIs('admin.inbox.*')])>
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                <span>Inbox inquiry</span>
            </a>
            <a href="{{ route('admin.account') }}" @class(['active' => request()->routeIs('admin.account*')])>
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/></svg>
                <span>Akun & keamanan</span>
            </a>
        </nav>
        <div class="admin-sidebar-bottom">
            <a class="admin-ext-link" href="{{ route('home') }}" target="_blank" rel="noopener">
                <span>Lihat website</span>
                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg>
            </a>
            <div class="admin-user-meta">
                <strong>{{ auth()->user()->name }}</strong>
                <small>{{ auth()->user()->email }}</small>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Keluar dari CMS</button>
            </form>
        </div>
    </aside>
    <main id="main" class="admin-main">
        <div class="admin-topline">
            <span>THAMRIN JAYA GROUP / CMS</span>
            <span class="admin-workspace-pill"><span class="status-dot"></span> ADMIN WORKSPACE</span>
        </div>
        <x-feedback/>
        @yield('content')
    </main>
</body>
</html>