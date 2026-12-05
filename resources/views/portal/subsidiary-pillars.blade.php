<ol class="gx-pillars">
@foreach($records as $record)
@php($visual = config('subsidiary_highlights.'.($company?->slug ?? '').'.pillars.'.$loop->index))
<li @class(['gx-pillar', 'has-media' => $visual])>
@if($visual)<div class="gx-pillar-media is-{{ $visual[1] }}"><img src="{{ asset($visual[0]) }}" alt="" loading="lazy"></div>@endif
<span class="gx-pillar-number" aria-hidden="true">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
<div class="gx-pillar-body">
<span class="gx-pillar-icon">@include('portal.gx-icon', ['icon' => $visual[2] ?? 'shield'])</span>
<h3>{{ $record->title }}</h3>
<p>{{ $record->description }}</p>
</div>
</li>
@endforeach
</ol>
