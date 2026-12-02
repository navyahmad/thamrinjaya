<section class="cms-section gp-group" id="{{ $sectionAnchor }}">
<div class="shell">
@if($preview && !$section->is_active)<p class="demo-note">Section nonaktif</p>@endif
<div class="cms-section-head"><h2>{{ $section->title ?: 'The Group' }}</h2>@if($section->subtitle)<p>{{ $section->subtitle }}</p>@endif</div>
<div class="gp-group-grid">
@forelse($records as $unit)
<article class="gp-group-unit">
<div class="gp-unit-logo {{ $unit->site?->appearance() === 'light' ? 'on-light' : 'on-dark' }}">
@if($logo = \App\Actions\Cms\MediaManager::url($unit->site?->logo_path))<img src="{{ $logo }}" alt="{{ $unit->site->logo_alt ?: $unit->name }}" loading="lazy">@else<strong>{{ $unit->short_name }}</strong>@endif
</div>
<span class="cms-kicker">{{ $unit->sector }}</span><h3>{{ $unit->name }}</h3>
<a class="cms-link" href="{{ route('company.show', $unit->slug) }}">Lihat profil <span aria-hidden="true"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span></a>
</article>
@empty<p class="empty-state">Informasi unit bisnis sedang diperbarui.</p>@endforelse
</div>
</div>
</section>
