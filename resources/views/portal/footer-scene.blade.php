<div class="cms-footer-scene" aria-hidden="true">
<svg viewBox="0 4 1440 150" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMax meet">
<defs>
<pattern id="tj-footer-hatch" width="22" height="22" patternTransform="rotate(28)" patternUnits="userSpaceOnUse">
<line x1="0" y1="0" x2="0" y2="22" stroke="currentColor" stroke-width="1" stroke-opacity=".14"/>
</pattern>
</defs>
<rect x="-960" y="4" width="3360" height="136" fill="url(#tj-footer-hatch)"/>
<path d="M-960 52 Q-480 74 0 64 Q190 22 448 48 T890 38 T1440 52 T2400 50" stroke="currentColor" stroke-width="1" stroke-opacity=".22"/>

<!-- Vertical panel dividers -->
<g stroke="currentColor" stroke-width="1.6" stroke-linecap="round">
<line x1="218" y1="8" x2="218" y2="140"/>
<line x1="448" y1="8" x2="448" y2="140"/>
<line x1="818" y1="8" x2="818" y2="140"/>
<line x1="1042" y1="8" x2="1042" y2="140"/>
</g>

<!-- Rumput kecil -->
<g stroke="currentColor" stroke-width="1.5" stroke-linecap="round">
@foreach([24, 96, 203, 684, 718, 800] as $x)<path d="M{{ $x }} 140 l-3 -6 M{{ $x }} 140 l3 -6"/>
@endforeach
</g>

<!-- Pohon: [pusat x, puncak mahkota, lebar]; termasuk pengisi sisi untuk layar lebar -->
<g stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
@foreach([[-640, 76, 32], [-598, 70, 36], [-420, 80, 30], [-250, 72, 36], [-205, 82, 30], [-82, 74, 34], [-38, 68, 38], [65, 72, 34], [123, 82, 30], [172, 75, 35], [597, 82, 33], [636, 70, 39], [764, 76, 38], [1307, 78, 33], [1345, 70, 37], [1385, 80, 33], [1478, 72, 36], [1522, 82, 30], [1648, 76, 34], [1820, 70, 38], [1862, 80, 30], [2040, 74, 35]] as [$x, $top, $w])
<rect x="{{ $x - $w / 2 }}" y="{{ $top }}" width="{{ $w }}" height="{{ 122 - $top }}" rx="{{ $w / 2 }}" fill="#f3edfe" fill-opacity=".8"/>
<path d="M{{ $x }} {{ $top + 12 }} V140 M{{ $x }} {{ $top + 27 }} l-7 -7 M{{ $x }} {{ $top + 36 }} l7 -7"/>
@endforeach
</g>

<!-- Panel 2: Factory Warehouse #1 -->
<g stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
<rect x="232" y="24" width="202" height="116" fill="#f3edfe" fill-opacity=".6"/>
<rect x="248" y="12" width="24" height="12"/>
<line x1="260" y1="12" x2="260" y2="24"/>
<rect x="294" y="12" width="24" height="12"/>
<line x1="306" y1="12" x2="306" y2="24"/>
<rect x="340" y="12" width="24" height="12"/>
<line x1="352" y1="12" x2="352" y2="24"/>

<!-- Rolling shutter bay -->
<rect x="246" y="48" width="102" height="92"/>
<line x1="246" y1="60" x2="348" y2="60"/>
<line x1="246" y1="72" x2="348" y2="72"/>
<line x1="246" y1="84" x2="348" y2="84"/>
<line x1="246" y1="96" x2="348" y2="96"/>
<line x1="246" y1="108" x2="348" y2="108"/>
<line x1="246" y1="120" x2="348" y2="120"/>
<line x1="246" y1="130" x2="348" y2="130"/>

<!-- Side door & square window -->
<rect x="366" y="68" width="30" height="72"/>
<circle cx="390" cy="105" r="1.6" fill="currentColor"/>
<rect x="406" y="68" width="20" height="24"/>
<line x1="416" y1="68" x2="416" y2="92"/>
<line x1="406" y1="80" x2="426" y2="80"/>
</g>

<!-- Panel 3: Stacked Cartons -->
<g stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
<!-- Bottom-left carton -->
<rect x="468" y="94" width="44" height="46" fill="#f3edfe" fill-opacity=".82"/>
<rect x="485" y="94" width="10" height="12"/>
<!-- Bottom-right carton -->
<rect x="516" y="90" width="46" height="50" fill="#f3edfe" fill-opacity=".82"/>
<rect x="534" y="90" width="10" height="13"/>
<!-- Top carton -->
<rect x="478" y="54" width="42" height="40" fill="#f3edfe" fill-opacity=".9"/>
<rect x="494" y="54" width="10" height="11"/>
</g>

<!-- Panel 4: Factory Office Building #2 -->
<g stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
<rect x="828" y="26" width="204" height="114" fill="#f3edfe" fill-opacity=".6"/>
<!-- 4 upper windows -->
<rect x="842" y="42" width="26" height="26"/><line x1="855" y1="42" x2="855" y2="68"/>
<rect x="890" y="42" width="26" height="26"/><line x1="903" y1="42" x2="903" y2="68"/>
<rect x="938" y="42" width="26" height="26"/><line x1="951" y1="42" x2="951" y2="68"/>
<rect x="986" y="42" width="26" height="26"/><line x1="999" y1="42" x2="999" y2="68"/>
<!-- Lower rolling bay -->
<rect x="854" y="88" width="82" height="52"/>
<line x1="854" y1="98" x2="936" y2="98"/>
<line x1="854" y1="108" x2="936" y2="108"/>
<line x1="854" y1="118" x2="936" y2="118"/>
<line x1="854" y1="128" x2="936" y2="128"/>
</g>

<!-- Panel 5: THAMRIN JAYA Signboard, TJ GROUP Box Truck -->
<g stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
<!-- Background dock windows -->
<rect x="1054" y="54" width="18" height="20"/>
<rect x="1256" y="54" width="18" height="20"/>

<!-- Overhead THAMRIN JAYA signboard -->
<rect x="1090" y="16" width="150" height="24" rx="2" fill="#f3edfe" fill-opacity=".92"/>
<line x1="1108" y1="40" x2="1108" y2="62"/>
<line x1="1222" y1="40" x2="1222" y2="62"/>
<text x="1165" y="32" text-anchor="middle" fill="currentColor" stroke="none" font-family="var(--font-sans), sans-serif" font-size="10.5" font-weight="700" letter-spacing="1.4">THAMRIN JAYA</text>

<!-- Box Truck -->
<rect x="1084" y="62" width="128" height="62" rx="2" fill="#f3edfe" fill-opacity=".95"/>
<text x="1148" y="97" text-anchor="middle" fill="currentColor" stroke="none" font-family="var(--font-sans), sans-serif" font-size="10.5" font-weight="700" letter-spacing="1.1">TJ GROUP</text>
<path d="M1212 76 H1246 L1266 99 V124 H1212 Z" fill="#f3edfe" fill-opacity=".95"/>
<path d="M1220 83 H1242 L1256 99 H1220 Z"/>
<line x1="1080" y1="124" x2="1270" y2="124"/>
<!-- Truck wheels -->
<circle cx="1110" cy="128" r="11" fill="#f3edfe"/><circle cx="1110" cy="128" r="4.2"/>
<circle cx="1190" cy="128" r="11" fill="#f3edfe"/><circle cx="1190" cy="128" r="4.2"/>
<circle cx="1242" cy="128" r="11" fill="#f3edfe"/><circle cx="1242" cy="128" r="4.2"/>
</g>

<!-- Continuous ground line & road track -->
<line x1="-960" y1="140" x2="2400" y2="140" stroke="currentColor" stroke-width="1.8"/>
<line x1="1044" y1="150" x2="1284" y2="150" stroke="currentColor" stroke-width="1.3" stroke-dasharray="9 6" stroke-opacity=".32"/>
</svg>
</div>
