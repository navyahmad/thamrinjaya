@extends('layouts.auth')
@section('title', 'Login admin')
@section('content')
<div class="auth-head">
    <h2>Masuk ke CMS</h2>
    <p>Gunakan email dan password akun administrator Anda.</p>
</div>
<form method="POST" action="{{ route('login.store') }}" class="auth-fields">
    @csrf
    <x-field name="email" label="Email" type="email" required autocomplete="username" autofocus placeholder="nama@perusahaan.com"/>
    <label class="field">
        <span>Password <span class="required">*</span></span>
        <span class="auth-pw-box">
            <input type="password" name="password" required autocomplete="current-password" placeholder="••••••••••••">
            <button type="button" class="auth-pw-toggle" data-pw-toggle aria-label="Tampilkan password" aria-pressed="false">
                <svg class="icon-eye" viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                <svg class="icon-eye-off" viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" hidden><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3.5 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" x2="22" y1="2" y2="22"/></svg>
            </button>
        </span>
        @error('password')<small class="field-error">{{ $message }}</small>@enderror
    </label>
    <div class="login-options">
        <label class="checkbox-row"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
        <a href="{{ route('password.request') }}">Lupa password?</a>
    </div>
    <button class="button auth-submit" type="submit">Masuk</button>
</form>
<p class="auth-security-note">
    <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
    <span>Akses khusus administrator · Dilindungi batas percobaan login &amp; 2FA</span>
</p>
<script>
document.querySelector('[data-pw-toggle]')?.addEventListener('click', function () {
    const box = this.closest('.auth-pw-box');
    const input = box?.querySelector('input');
    if (!input) return;
    const show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    this.querySelector('.icon-eye').hidden = show;
    this.querySelector('.icon-eye-off').hidden = !show;
    this.setAttribute('aria-pressed', show ? 'true' : 'false');
    this.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
});
</script>
@endsection