<div class="gp-items gp-items-{{ $section->type }}">
@foreach($records as $item)
<article @class(['gp-item', 'is-'.$item->key => $section->type === 'vision_mission'])>
@if($subsidiaryLayout && $section->type === 'vision_mission' && $item->key === 'vision' && ($gxVisionPhoto = \App\Actions\Cms\MediaManager::url($company?->banner_path)))
<img class="gx-vm-photo" src="{{ $gxVisionPhoto }}" alt="" loading="lazy">
@endif
@if($preview && !$item->is_active)<p class="demo-note">Item nonaktif</p>@endif
@php($image = \App\Actions\Cms\MediaManager::url($item->image_path))
@if(in_array($section->type, ['clients', 'csr', 'certifications'], true))
<div class="gp-item-media">
@if($image)<img src="{{ $image }}" alt="{{ $item->image_alt ?: $item->title }}" loading="lazy">
@else<div class="gp-placeholder"><span class="gp-placeholder-mark" aria-hidden="true">{{ $section->type === 'certifications' ? '▤' : ($section->type === 'clients' ? '+' : '▧') }}</span><span>{{ match($section->type) { 'clients' => 'Logo belum tersedia', 'certifications' => 'Dokumen belum tersedia', default => 'Dokumentasi belum tersedia' } }}</span></div>@endif
</div>
@endif
<div class="gp-item-copy">
@if($section->type === 'vision_mission')
<div class="gx-vm-head">
@if($subsidiaryLayout)<span class="gx-vm-icon">@include('portal.gx-icon', ['icon' => $item->key === 'vision' ? 'eye' : 'target'])</span>@endif
<span class="cms-kicker">{{ $item->key === 'vision' ? 'Visi' : 'Misi' }}</span>
<span class="gp-index" aria-hidden="true">{{ $item->key === 'vision' ? '01' : '02' }}</span>
</div>
@endif
@if($section->type === 'capacity')
@if($subsidiaryLayout && ($visual = config('subsidiary_highlights.'.($company?->slug ?? '').'.capacity.'.$loop->index)))
<div class="gx-cap-media is-{{ $visual[1] }}"><img src="{{ asset($visual[0]) }}" alt="" loading="lazy"></div>
@endif
<span class="gx-cap-icon" aria-hidden="true">
@switch($item->settings['icon'] ?? 'factory')
@case('machine')
<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9c.26.6.77 1.05 1.51 1.09H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
@break
@case('quality')
<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
@break
@default
<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M2 20h20M5 20V9l5 3V9l5 3V5h4v15"/></svg>
@endswitch
</span>
@if($item->value)
<div class="gp-capacity-value">
<strong>{{ $item->value }}</strong>@if($item->unit)<span>{{ $item->unit }}</span>@endif
</div>
@endif
@endif
<h3>{{ $item->title }}</h3>
@if($item->subtitle)<p class="gx-item-sub">{{ $item->subtitle }}</p>@endif
@if($item->body)
@if($subsidiaryLayout && in_array($section->type, ['vision_mission', 'capacity'], true) && str_contains($item->body, "\n"))
<ul class="gx-list">@foreach(array_values(array_filter(array_map('trim', explode("\n", $item->body)))) as $line)<li>{{ $line }}</li>@endforeach</ul>
@else<p class="cms-copy">{{ $item->body }}</p>@endif
@endif
@if($item->occurred_on)<time datetime="{{ $item->occurred_on->format('Y-m-d') }}">{{ $item->occurred_on->format('d M Y') }}</time>@endif
@if($section->type === 'certifications')
@if($issuer = $item->settings['issuer'] ?? null)<p>{{ $issuer }}</p>@endif
@if($pdf = \App\Actions\Cms\MediaManager::url($item->file_path))<a class="cms-link" href="{{ $pdf }}" target="_blank" rel="noopener noreferrer">Lihat sertifikat PDF ↗</a>@endif
@endif
@if($link = $content->link($item->link_url, $page, $preview))<a class="cms-link" href="{{ $link }}">{{ $item->link_label ?: 'Selengkapnya' }} <span aria-hidden="true"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span></a>@endif
</div>
</article>
@endforeach
</div>
