@if(session('status'))
<div class="notice success" role="status" data-auto-dismiss>
    <span class="notice-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>
    <div class="notice-body">
        <strong>Berhasil</strong>
        <p>{{ match(session('status')) { 'password-updated' => 'Password berhasil diperbarui.', 'two-factor-authentication-enabled' => 'Pindai QR lalu verifikasi kode untuk menyelesaikan aktivasi.', 'two-factor-authentication-confirmed' => '2FA berhasil diaktifkan. Simpan recovery code Anda.', 'two-factor-authentication-disabled' => '2FA dinonaktifkan.', 'recovery-codes-generated' => 'Recovery code baru telah dibuat.', default => session('status') } }}</p>
    </div>
    <button type="button" class="notice-close" onclick="this.closest('.notice').remove()" aria-label="Tutup notifikasi">×</button>
</div>
@endif
@if(session('success'))
<div class="notice success" role="status" data-auto-dismiss>
    <span class="notice-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>
    <div class="notice-body">
        <strong>Pesan terkirim</strong>
        <p>{{ session('success') }}</p>
    </div>
    <button type="button" class="notice-close" onclick="this.closest('.notice').remove()" aria-label="Tutup notifikasi">×</button>
</div>
@endif
@if($errors->any())
<div class="notice error" role="alert">
    <span class="notice-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg></span>
    <div class="notice-body">
        <strong>Periksa kembali isian Anda.</strong>
        <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
    <button type="button" class="notice-close" onclick="this.closest('.notice').remove()" aria-label="Tutup notifikasi">×</button>
</div>
@endif
<script>document.querySelectorAll('.cms-public [data-auto-dismiss]').forEach(el => setTimeout(() => el.remove(), 6000));</script>