@php
    $icons = ['Instagram' => 'instagram', 'Facebook' => 'facebook', 'TikTok' => 'tiktok', 'YouTube' => 'youtube'];
@endphp
@if ($settings->socialLinks())
    <ul {{ $attributes->class('social-links') }}>
        @foreach ($settings->socialLinks() as $label => $url)
            <li>
                <a href="{{ $url }}" rel="noopener" target="_blank">
                    <x-glyph :name="$icons[$label]" />
                    <span>{{ $label }}</span>
                    <span class="sr-only">(отваря се в нов прозорец)</span>
                </a>
            </li>
        @endforeach
    </ul>
@endif
