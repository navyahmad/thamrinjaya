@php
$gxBannerImg = \App\Actions\Cms\MediaManager::url($company?->banner_path);
$gxProductCount = $company?->products()->where('is_active', true)->count() ?? 0;
$gxWhatsappUrl = $footerWhatsapp ? 'https://wa.me/'.$footerWhatsapp.'?text='.urlencode('Halo '.$site->resolvedName().', saya ingin berdiskusi mengenai kebutuhan Anda.') : null;
@endphp
<section class="gx-banner" aria-label="Ajakan bekerja sama"><div class="shell">
<div class="gx-banner-box" @if($gxBannerImg) style="--gx-bg:url('{{ $gxBannerImg }}')" @endif>
<div class="gx-banner-copy">
<p class="gx-banner-badge"><i aria-hidden="true"></i>{{ $company?->short_name }}@if($company?->sector) · {{ $company->sector }}@endif</p>
<h2>Mari wujudkan kebutuhan Anda bersama <em>{{ $company?->short_name }}</em></h2>
@if($company?->tagline)<p class="gx-banner-tagline">{{ $company->tagline }}</p>@endif
<div class="gx-banner-actions">
<a class="gx-banner-primary" href="{{ $gxWhatsappUrl ?? '#cluster-contact' }}" @if($gxWhatsappUrl) target="_blank" rel="noopener noreferrer" @endif><span>Hubungi kami</span><i aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7M8 7h9v9"/></svg></i></a>
@if($gxProductCount)<a class="gx-banner-secondary" href="#cluster-service-products">Lihat {{ $gxProductCount }} produk kami</a>@endif
</div>
</div>
</div>
</div></section>
