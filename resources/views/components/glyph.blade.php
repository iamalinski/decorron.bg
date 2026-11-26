@props(['name'])
<svg {{ $attributes->merge(['aria-hidden' => 'true', 'focusable' => 'false', 'viewBox' => '0 0 24 24', 'fill' => 'none', 'stroke' => 'currentColor', 'stroke-width' => '1.6', 'stroke-linecap' => 'round', 'stroke-linejoin' => 'round']) }}>
@switch($name)
    @case('menu')<path d="M4 7h16M4 12h16M4 17h16"/>@break
    @case('close')<path d="M6 6l12 12M18 6 6 18"/>@break
    @case('arrow-right')<path d="M5 12h14M13 6l6 6-6 6"/>@break
    @case('chevron')<path d="m9 5 7 7-7 7"/>@break
    @case('arrow-up-right')<path d="M7 17 17 7M8 7h9v9"/>@break
    @case('sparkle')<path d="M12 2c.6 4.8 2.6 7.6 8 10-5.4 2.4-7.4 5.2-8 10-.6-4.8-2.6-7.6-8-10 5.4-2.4 7.4-5.2 8-10z" fill="currentColor" stroke="none"/>@break
    @case('arrow-left')<path d="M19 12H5M11 6l-6 6 6 6"/>@break
    @case('phone')<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/>@break
    @case('mail')<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>@break
    @case('check')<circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/>@break
    @case('alert')<circle cx="12" cy="12" r="9"/><path d="M12 7v6M12 16.5v.5"/>@break
    @case('play')<circle cx="12" cy="12" r="11" fill="rgba(33,33,33,.55)" stroke="currentColor"/><path d="M10 8.5v7l6-3.5z" fill="currentColor" stroke="none"/>@break
    @case('instagram')<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r=".8" fill="currentColor"/>@break
    @case('facebook')<path d="M14 8h3V4h-3a4 4 0 0 0-4 4v3H7v4h3v6h4v-6h3l1-4h-4V8a0 0 0 0 1 0 0z"/>@break
    @case('tiktok')<path d="M14 3v11.5a3.5 3.5 0 1 1-3.5-3.5M14 3c.5 2.5 2.5 4.5 5 4.8"/>@break
    @case('youtube')<rect x="2.5" y="5.5" width="19" height="13" rx="4"/><path d="m10 9 5 3-5 3z" fill="currentColor"/>@break
@endswitch
</svg>
