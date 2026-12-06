@php
$total = $records->count();
$pad = fn (int $number): string => str_pad((string) $number, 2, '0', STR_PAD_LEFT);
$headingTag = $heroSection?->is($section) ? 'h1' : 'h2';
$unitTag = $headingTag === 'h1' ? 'h2' : 'h3';
$words = preg_split('/\s+/', trim((string) ($section->title ?: $site->resolvedName())));
$lastWord = count($words) > 1 ? array_pop($words) : null;
@endphp
<div class="journey-section" id="{{ $sectionAnchor ?? $section->key }}">
@if($preview && !$section->is_active)<p class="demo-note shell">Section nonaktif</p>@endif
@php
$heroSlides = collect(config('portal_hero', []))->map(fn ($files, $slug) => ['slug' => $slug, 'files' => array_slice($files, 0, 3), 'data' => config('showcase.'.$slug)])
    ->filter(fn ($slide) => $slide['data'])->values();
$activeSlugs = \App\Models\Service::whereIn('slug', $heroSlides->pluck('slug'))->where('is_active', true)->pluck('slug')->all();
$heroSlides = $heroSlides->filter(fn ($slide) => in_array($slide['slug'], $activeSlugs, true))->values();
$photos = [
    ['file' => 'start-produk', 'alt' => 'Ragam hasil produk kemasan cetak'],
    ['file' => 'depan', 'alt' => 'Gedung kantor dan pabrik tampak depan'],
    ['file' => 'kerja', 'alt' => 'Operator bekerja di area mesin produksi'],
    ['file' => 'depan1', 'alt' => 'Area depan pabrik dengan kanopi'],
    ['file' => 'kerja1', 'alt' => 'Gudang penyimpanan produk'],
    ['file' => 'room', 'alt' => 'Lobi gedung dengan tangga melingkar'],
];
@endphp
<section class="ph-hero" data-ph-hero aria-roledescription="carousel" aria-label="Galeri foto perusahaan">
<div class="ph-slides" aria-hidden="true">
@foreach($photos as $photo)
<div @class(['ph-slide', 'is-active' => $loop->first]) data-ph-slide><img src="{{ asset('images/portal/'.$photo['file'].'.webp') }}" alt="" width="1920" height="1080" decoding="async" @if($loop->first) fetchpriority="high" @else loading="eager" @endif></div>
@endforeach
</div>
<div class="ph-shade" aria-hidden="true"></div>
<div class="shell ph-inner">
<div class="ph-copy">
<span class="ph-eyebrow">{{ $site->resolvedName() }}</span>
<{{ $headingTag }} class="ph-title">Solusi kemasan <span>&amp; industri rokok</span> terpadu</{{ $headingTag }}>
<i class="ph-line" aria-hidden="true"></i>
<p>{{ $total ?: 6 }} perusahaan di bawah satu grup, melayani material rokok, kemasan cetak, mesin tembakau, serta karton dan converting untuk kebutuhan industri Anda.</p>
<div class="ph-actions"><a class="ph-btn" href="#unit-usaha">Jelajahi unit usaha <span aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span></a><a class="ph-btn is-ghost" href="#achievement">Lihat pencapaian</a></div>
</div>
<div class="ph-side">
<div class="ph-dots" role="group" aria-label="Pilih foto">@foreach($photos as $photo)<button type="button" @class(['is-active' => $loop->first]) data-ph-dot aria-label="Foto {{ $loop->iteration }}: {{ $photo['alt'] }}" @if($loop->first) aria-current="true" @endif></button>@endforeach</div>
</div>
</div>
</section>
@php
$ico = [
 'award' => '<path d="M12 15a6 6 0 1 0 0-12 6 6 0 0 0 0 12z"/><path d="m8.5 14 -1.5 7 5-3 5 3-1.5-7"/>',
 'box' => '<path d="M21 8v12H3V8"/><path d="M1 3h22v5H1z"/><path d="M10 12h4"/>',
 'factory' => '<path d="M2 20V8l6 4V8l6 4V4h4v16z"/><path d="M6 16h2M11 16h2M16 16h2"/>',
];
$achievements = [
 ['icon' => 'factory', 'value' => $total, 'suffix' => '', 'label' => 'Unit usaha', 'photo' => 'kerja'],
 ['icon' => 'box', 'value' => max(1, $heroSlides->count()), 'suffix' => '', 'label' => 'Lini produk', 'photo' => 'kerja1'],
 ['icon' => 'award', 'value' => 30, 'suffix' => '+', 'label' => 'Tahun pengalaman (contoh)', 'photo' => 'depan1'],
];
$clientUnits = $records->filter(fn ($unit) => $unit->site?->logo_path)->values();
// Logo klien grup (section Clients milik situs holding); bila kosong, tampilkan logo unit usaha seperti semula.
$gcSection = \App\Models\PageSection::where('type', 'clients')->where('is_active', true)->whereHas('page', fn ($query) => $query->where('site_id', $site->id))->first();
$groupClients = $gcSection ? $content->records($gcSection, $site, $preview)->filter(fn ($item) => \App\Actions\Cms\MediaManager::url($item->image_path))->values() : collect();
$pcItems = $groupClients->isNotEmpty() ? $groupClients : $clientUnits;
@endphp
<section class="pa-section" id="achievement" aria-labelledby="achievement-title">
<div class="shell">
<div class="pa-head" data-reveal><h2 id="achievement-title">Achievement</h2><p>Pencapaian kami dalam angka terus bertumbuh dari waktu ke waktu.</p></div>
<div class="pa-grid">
@foreach($achievements as $item)
<article class="pa-card" data-reveal style="--pa-img:url('{{ asset('images/portal/'.$item['photo'].'.webp') }}')">
<span class="pa-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">{!! $ico[$item['icon']] !!}</svg></span>
<strong><span data-count="{{ $item['value'] }}">{{ $item['value'] }}</span>{{ $item['suffix'] }}</strong>
<span class="pa-label">{{ $item['label'] }}</span>
</article>
@endforeach
</div>
</div>
</section>
@if($pcItems->isNotEmpty())
@php $pcSplit = $groupClients->count() >= 12; @endphp
<section @class(['pc-section', 'is-light' => $groupClients->isNotEmpty()]) id="client" aria-labelledby="client-title">
<div class="shell">
<div class="pc-head" data-reveal>
<h2 class="pc-title" id="client-title">Dipercaya oleh perusahaan-perusahaan terkemuka</h2>
<p class="pc-subtitle">{{ $groupClients->isNotEmpty() ? 'Perusahaan yang telah bekerja sama dengan unit usaha Thamrin Jaya Group.' : 'Unit usaha manufaktur dan industri strategis yang tergabung dalam jaringan Thamrin Jaya Group.' }}</p>
</div>
<div class="pc-marquee">
@for($row = 0; $row < 2; $row++)
@php
$pcRowItems = $pcSplit ? $pcItems->chunk((int) ceil($pcItems->count() / 2))->get($row, collect()) : ($row === 1 ? $pcItems->reverse() : $pcItems);
$pcReps = max($pcSplit ? 1 : 2, (int) ceil(8 / max(1, $pcRowItems->count())));
// Kecepatan tetap (sekitar 60 px per detik) berapa pun jumlah logonya.
$pcSeconds = max(36, (int) round($pcRowItems->count() * $pcReps * 266 / 60));
@endphp
<div @class(['gx-marquee-row', 'is-reverse' => $row % 2 === 1])><div class="gx-marquee-track" style="--gx-seconds: {{ $pcSeconds }}s">
@for($copy = 0; $copy < 2; $copy++)
<ul class="gx-marquee-set" @if($copy === 1 || $row === 1) aria-hidden="true" @endif>
@for($rep = 0; $rep < $pcReps; $rep++)
@foreach($pcRowItems as $unit)
@if($groupClients->isNotEmpty())
<li class="pc-logo is-client">
<span class="pc-logo-card"><img src="{{ \App\Actions\Cms\MediaManager::url($unit->image_path) }}" alt="{{ $unit->image_alt ?: $unit->title }}" loading="lazy"></span>
</li>
@else
<li class="pc-logo">
<a href="{{ route('company.show', $unit->slug) }}" @if($copy === 1 || $row === 1) tabindex="-1" @endif>
<img src="{{ \App\Actions\Cms\MediaManager::url($unit->site->logo_path) }}" alt="{{ $unit->site->logo_alt ?: $unit->name }}" loading="lazy">
<span class="pc-logo-name">{{ $unit->short_name }}</span>
</a>
</li>
@endif
@endforeach
@endfor
</ul>
@endfor
</div></div>
@endfor
</div>
</div>
</section>
@endif
@if($driveId = config('portal_video.drive_id'))
<section class="pv-section" id="profil" aria-labelledby="profil-title">
<div class="shell">
<div class="pv-head" data-reveal><h2 class="pg-title" id="profil-title">Mengenal <span class="pj-grad">Thamrin Jaya Group</span></h2></div>
<div class="pv-frame" data-reveal data-pv data-src="https://drive.google.com/file/d/{{ $driveId }}/preview">
<button type="button" class="pv-play" data-pv-play aria-label="Putar video {{ config('portal_video.title') }}" style="--pv-img:url('{{ asset('images/portal/'.config('portal_video.poster').'.webp') }}')"><span class="pv-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="30" height="30" fill="currentColor"><path d="M8 5v14l11-7z"/></svg></span><span class="pv-cap">Putar video profil perusahaan</span></button>
<noscript><a class="pv-fallback" href="https://drive.google.com/file/d/{{ $driveId }}/view" target="_blank" rel="noopener noreferrer">Tonton video di Google Drive</a></noscript>
</div>
</div>
</section>
@endif
@if($records->isEmpty())
<p class="empty-state">Informasi unit bisnis sedang diperbarui.</p>
@else
<section class="pg-units" id="unit-usaha" aria-labelledby="unit-usaha-title">
<noscript><style>.pg-card{opacity:1!important;transform:none!important}</style></noscript>
<div class="shell">
<div class="pg-head" data-reveal>
<h2 class="pg-title" id="unit-usaha-title">Unit usaha <span class="pj-grad">kami</span></h2>
<p>{{ $total }} perusahaan di bawah {{ $site->resolvedName() }}, masing-masing menekuni bidangnya sendiri.</p>
</div>
<div class="pg-grid" data-unit-grid>
@foreach($records as $unit)
@php
$accent = preg_match('/^#[a-fA-F0-9]{6}$/', $unit->site?->primary_color ?? '') ? $unit->site->primary_color : 'var(--red)';
$logo = \App\Actions\Cms\MediaManager::url($unit->site?->logo_path);
$photo = \App\Actions\Cms\MediaManager::url($unit->banner_path) ?: asset('images/'.$unit->illustration.'.svg');
@endphp
<article class="pg-card" id="company-{{ $unit->id }}" style="--c: {{ $accent }}; --n: {{ $loop->index % 3 }}" data-reveal>
<div class="pg-photo"><img src="{{ $photo }}" alt="{{ $unit->sector }}" width="640" height="400" loading="lazy" decoding="async"></div>
<div @class(['pg-logo', 'is-dark' => $unit->site?->appearance() !== 'light', 'has-larger-artwork' => in_array($unit->slug, ['multipack', 'hte-rotopack', 'maxtech', 'sinar-jaya'], true)])>@if($logo)<img src="{{ $logo }}" alt="{{ $unit->site->logo_alt ?: $unit->name }}" loading="lazy">@else<span aria-hidden="true">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($unit->short_name, 0, 2)) }}</span>@endif</div>
<div class="pg-body">
<span class="pg-no" aria-hidden="true">{{ $pad($loop->iteration) }}</span>
<span class="pg-sector">{{ $unit->sector }}</span>
<h3>{{ $unit->short_name }}</h3>
<p class="pg-name">{{ $unit->name }}</p>
<p class="pg-sum">{{ $unit->summary }}</p>
<a class="pg-link" href="{{ route('company.show', $unit->slug) }}"><span>Lihat profil</span><i aria-hidden="true"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></i></a>
</div>
</article>
@endforeach
</div>
</div>
</section>
@endif
</div>
