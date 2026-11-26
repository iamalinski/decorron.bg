{{-- Original decorative line art. Always aria-hidden and non-interactive. --}}
@props(['name' => 'sprig'])
@switch($name)
    @case('sprig')
        <svg {{ $attributes->class('ornament')->merge(['viewBox' => '0 0 160 40', 'fill' => 'none', 'stroke' => 'currentColor', 'stroke-width' => '1', 'stroke-linecap' => 'round', 'aria-hidden' => 'true', 'focusable' => 'false']) }}>
            <path data-draw d="M4 22c26-3 52-3 78-2s50 2 74-1"/>
            <path data-draw d="M26 21c-2-6 2-11 8-12 1 6-2 10-8 12zM44 20c-1-6 3-10 9-10 0 6-3 9-9 10zM62 20c0-6 4-9 10-9-1 6-4 9-10 9zM34 21c3 5 8 7 13 6-2-5-7-7-13-6zM54 21c3 5 8 7 13 6-2-5-7-7-13-6zM74 20c3 5 8 7 13 6-2-5-7-7-13-6z"/>
            <path data-draw d="M100 20c3-5 8-7 13-6-2 5-7 7-13 6zM118 19c3-5 8-7 13-6-2 5-7 7-13 6zM108 21c-1 5 2 9 7 10 1-5-2-9-7-10zM127 20c-1 5 2 9 7 10 1-5-2-9-7-10z"/>
            <circle cx="150" cy="18" r="1.6" fill="currentColor" stroke="none"/>
        </svg>
        @break
    @case('arch')
        <svg {{ $attributes->class('ornament')->merge(['viewBox' => '0 0 200 260', 'fill' => 'none', 'stroke' => 'currentColor', 'stroke-width' => '1', 'aria-hidden' => 'true', 'focusable' => 'false', 'preserveAspectRatio' => 'xMidYMid meet']) }}>
            <path data-draw d="M10 258V100a90 90 0 0 1 180 0v158"/>
            <path data-draw d="M24 258V102a76 76 0 0 1 152 0v156" opacity=".6"/>
        </svg>
        @break
    @case('olive')
        <svg {{ $attributes->class('ornament')->merge(['viewBox' => '0 0 120 160', 'fill' => 'none', 'stroke' => 'currentColor', 'stroke-width' => '1', 'stroke-linecap' => 'round', 'aria-hidden' => 'true', 'focusable' => 'false']) }}>
            <path data-draw d="M18 156C40 118 64 72 104 6"/>
            <path data-draw d="M34 128c-10-4-15-12-14-22 10 4 15 12 14 22zM44 110c10-2 18 2 22 11-10 2-18-2-22-11zM52 92c-9-5-13-13-11-23 9 5 13 13 11 23zM63 75c10-1 17 4 20 13-10 1-17-4-20-13zM71 57c-8-6-11-15-8-24 8 6 11 15 8 24zM83 41c10 0 16 6 18 15-10 0-16-6-18-15z"/>
            <ellipse cx="94" cy="26" rx="4" ry="6" transform="rotate(30 94 26)"/>
        </svg>
        @break
    @case('sparkle')
        <svg {{ $attributes->class('ornament')->merge(['viewBox' => '0 0 24 24', 'fill' => 'currentColor', 'aria-hidden' => 'true', 'focusable' => 'false']) }}>
            <path d="M12 2c.6 4.8 2.6 7.6 8 10-5.4 2.4-7.4 5.2-8 10-.6-4.8-2.6-7.6-8-10 5.4-2.4 7.4-5.2 8-10z"/>
        </svg>
        @break
@endswitch
