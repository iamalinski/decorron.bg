@extends('layouts.app')

@section('content')
    <x-breadcrumbs />

    <article>
        <header class="page-intro">
            <div class="container-site page-intro__inner">
                @if ($project->eventType)
                    <p class="eyebrow"><a href="{{ $project->eventType->url() }}">{{ $project->eventType->name }}</a></p>
                @endif
                <p class="script" aria-hidden="true" data-reveal>история в детайли</p>
                <h1 class="break-anywhere" data-split>{{ $project->title }}</h1>
                <div class="divider" aria-hidden="true" data-reveal><x-glyph name="sparkle" /></div>
                <dl class="project-meta" data-reveal>
                    @if ($project->event_date)
                        <div><dt>Дата</dt><dd>{{ $project->event_date->locale('bg')->translatedFormat('j F Y') }} г.</dd></div>
                    @endif
                    @if ($project->place)
                        <div><dt>Място</dt><dd>{{ $project->place }}</dd></div>
                    @endif
                </dl>
            </div>
        </header>

        <div class="container-site">
            @if ($project->cover)
                <div class="mat">
                    <div class="frame frame--16x9">
                        <x-picture :path="$project->cover" :alt="$project->cover_alt ?: $project->title" sizes="(min-width: 80rem) 1200px, 100vw" :eager="true" />
                    </div>
                </div>
            @endif

            <div class="prose-site project-story" data-reveal>
                @if ($project->excerpt)
                    <p class="lead">{{ $project->excerpt }}</p>
                @endif
                {!! \App\Support\Html::paragraphs($project->description) !!}
            </div>

            @if ($project->galleryItems())
                <section aria-labelledby="galeriya" style="margin-bottom: clamp(72px, 9vw, 128px)">
                    <x-section-heading script="мигове от празника" title="Галерия" id="galeriya" />
                    <x-gallery :items="$project->galleryItems()" label="Снимки от {{ $project->title }}" />
                </section>
            @endif

            @if ($videoId = $project->youtubeId())
                <section aria-labelledby="video" style="margin-bottom: clamp(72px, 9vw, 128px)">
                    <x-section-heading title="Видео" id="video" />
                    <x-youtube :id="$videoId" :title="$project->title" />
                </section>
            @endif
        </div>
    </article>

    @if ($relatedProducts->isNotEmpty())
        <section class="section section--linen" aria-labelledby="izpolzvani">
            <div class="container-site">
                <x-section-heading script="използвани в проекта" eyebrow="Цени" title="Декорации от този проект" id="izpolzvani" />
                <div class="grid-cards">
                    @foreach ($relatedProducts as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="section section--tight">
        <div class="container-site">
            @if ($previous || $next)
                <nav class="project-nav" aria-label="Други проекти">
                    <div>
                        @if ($previous)
                            <a href="{{ $previous->url() }}" rel="prev"><span>Предишен проект</span><span>{{ $previous->title }}</span></a>
                        @endif
                    </div>
                    <div>
                        @if ($next)
                            <a class="project-nav__next" href="{{ $next->url() }}" rel="next"><span>Следващ проект</span><span>{{ $next->title }}</span></a>
                        @endif
                    </div>
                </nav>
            @endif

            <div style="margin-top: clamp(48px, 6vw, 80px)">
                <x-cta-band title="Харесвате ли тази декорация?" text="Ще я адаптираме за вашето събитие – с вашите цветове, размери и детайли. Изпратете ни запитване и ще получите предложение." />
            </div>
        </div>
    </section>
@endsection
