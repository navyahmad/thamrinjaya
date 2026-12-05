<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
@switch($icon)
@case('eye')<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/>@break
@case('target')<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1.2"/>@break
@case('drop')<path d="M12 2.7 6.4 8.4a8 8 0 1 0 11.2 0Z"/><path d="M8.5 14.5a3.6 3.6 0 0 0 3.5 3"/>@break
@case('box')<path d="M21 8 12 3 3 8v8l9 5 9-5Z"/><path d="m3 8 9 5 9-5M12 13v8M7.5 5.5l9 5"/>@break
@case('layers')<path d="m12 3 9 5-9 5-9-5Z"/><path d="m3 13 9 5 9-5M3 17.5l9 5 9-5"/>@break
@case('clock')<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.5 2"/>@break
@case('tag')<path d="M3 11V4a1 1 0 0 1 1-1h7l10 10-8 8Z"/><circle cx="7.5" cy="7.5" r="1.4"/>@break
@case('truck')<path d="M2 6h12v10H2zM14 9h4l4 4v3h-8"/><circle cx="6" cy="18" r="2"/><circle cx="18" cy="18" r="2"/>@break
@case('printer')<path d="M6 9V3h12v6M6 18H3v-8a1 1 0 0 1 1-1h16a1 1 0 0 1 1 1v8h-3"/><path d="M6 14h12v7H6z"/>@break
@case('flask')<path d="M9 3h6M10 3v6l-5.5 9.5A1.7 1.7 0 0 0 6 21h12a1.7 1.7 0 0 0 1.5-2.5L14 9V3"/><path d="M7.5 15h9"/>@break
@case('gear')<circle cx="12" cy="12" r="3.2"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3M4.9 4.9 7 7M17 17l2.1 2.1M19.1 4.9 17 7M7 17l-2.1 2.1"/><circle cx="12" cy="12" r="7"/>@break
@case('wrench')<path d="M14.7 6.3a4 4 0 0 0-5.4 5.2L3 17.8V21h3.2l6.3-6.3a4 4 0 0 0 5.2-5.4l-2.9 2.9-3-3Z"/>@break
@case('handshake')<path d="m11 17 2 2a1.4 1.4 0 0 0 2-2M14 15l2.5 2.5a1.4 1.4 0 0 0 2-2L14 11l-3 3a2 2 0 0 1-3-3l4-4 3 1 3-1 3 7-2.500 2M3 6l-1 8 6 5M3 6l4 1 5-2"/>@break
@case('grid')<rect x="3" y="3" width="7.500" height="7.500" rx="1.500"/><rect x="13.500" y="3" width="7.500" height="7.500" rx="1.500"/><rect x="3" y="13.500" width="7.500" height="7.500" rx="1.500"/><rect x="13.500" y="13.500" width="7.500" height="7.500" rx="1.500"/>@break
@case('brush')<path d="M20 4 9.500 14.500M14 4h6v6"/><path d="M9.500 14.500c-3-1-5 1-5 3.500 0 1.500-1 2.500-2 3 3.500 1 8 .500 8.500-3.500Z"/>@break
@default<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m8.500 12 2.500 2.500 4.500-4.500"/>
@endswitch
</svg>
