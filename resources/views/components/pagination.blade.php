@php
    // Page 1 always links to the clean URL (no ?page=1) to avoid duplicate URLs.
    $cleanUrl = fn (?string $url) => $url ? rtrim(preg_replace('/([?&])page=1(?:&|$)/', '$1', $url), '?&') : $url;
@endphp
@if ($paginator->hasPages())
    <nav class="pagination" aria-label="Страници">
        <ul>
            <li>
                @if ($paginator->onFirstPage())
                    <span class="is-disabled" aria-disabled="true">Предишна</span>
                @else
                    <a href="{{ $cleanUrl($paginator->previousPageUrl()) }}" rel="prev">Предишна</a>
                @endif
            </li>
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li><span class="is-disabled" aria-hidden="true">…</span></li>
                @endif
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        <li>
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page">{{ $page }}</span>
                            @else
                                <a href="{{ $cleanUrl($url) }}" aria-label="Страница {{ $page }}">{{ $page }}</a>
                            @endif
                        </li>
                    @endforeach
                @endif
            @endforeach
            <li>
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next">Следваща</a>
                @else
                    <span class="is-disabled" aria-disabled="true">Следваща</span>
                @endif
            </li>
        </ul>
    </nav>
@endif
