<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>@yield('title') — Thamrin Jaya CMS</title>
    <link rel="icon" href="{{ asset('images/logo.webp') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="auth-body">
    <aside class="auth-story">
        <div class="auth-story-brand">
            <x-brand/>
        </div>
        <div class="auth-story-copy">
            <span class="eyebrow">PORTAL INTERNAL · THAMRIN JAYA GROUP</span>
            <h1>Satu ruang kerja untuk <em>enam unit usaha.</em></h1>
            <p>Perbarui profil perusahaan, katalog produk, dan pesan masuk dari satu tempat yang terintegrasi.</p>
        </div>
        <div class="auth-story-foot">
            <span>PT Thamrin Jaya Group</span>
            <span>CMS Workspace</span>
        </div>
    </aside>
    <main class="auth-main">
        <div class="auth-top">
            <a class="auth-back" href="{{ route('home') }}"><svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6"/></svg><span>Kembali ke website</span></a>
        </div>
        <div class="auth-form">
            <x-feedback/>
            @yield('content')
        </div>
        <small class="auth-copy">© {{ date('Y') }} PT Thamrin Jaya Group</small>
    </main>
</body>
</html>