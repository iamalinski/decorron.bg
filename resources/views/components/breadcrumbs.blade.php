@inject('seo', 'App\Services\SeoService')
@php $crumbs = $seo->getBreadcrumbs(); @endphp
@if (count($crumbs) > 1)
    <nav class="breadcrumbs container-site" aria-label="Навигационна пътека">
        <ol>
            @foreach ($crumbs as $crumb)
                <li>
                    @if ($loop->last)
                        <span aria-current="page">{{ $crumb['name'] }}</span>
                    @else
                        <a href="{{ $crumb['url'] }}">{{ $crumb['name'] }}</a>
                    @endif
                </li>
            @endforeach
        </ol>
    </nav>
@endif
