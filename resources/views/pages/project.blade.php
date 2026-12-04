@extends('layouts.app')

@section('content')
    <x-breadcrumbs />

    <article>
        {{-- The vertical cover on the left; title, details and story on the right. --}}
        <div class="container-site">
            <div @class(['project-hero', 'project-hero--no-cover' => ! $project->cover])>
                @if ($project->cover)
                    <div class="mat project-hero__media">
                        <div class="frame frame--3x4">
                            <x-picture :path="$project->cover" :alt="$project->cover_alt ?: $project->title" sizes="(min-width: 64rem) 520px, (min-width: 48rem) 42vw, 100vw" :eager="true" />
                        </div>
                    </div>
                @endif

                <div class="project-hero__body">
                    <header class="project-hero__head">
                        @if ($project->eventType)
                            <p class="eyebrow"><a href="{{ $project->eventType->url() }}">{{ $project->eventType->name }}</a></p>
                        @endif
                        <h1 class="break-anywhere" data-split>{{ $project->title }}</h1>
                        <dl class="project-meta" data-reveal>
                            @if ($project->event_date)
                                <div><dt>Дата</dt><dd>{{ $project->event_date->locale('bg')->translatedFormat('j F Y') }} г.</dd></div>
                            @endif
                            @if ($project->place)
                                <div><dt>Място</dt><dd>{{ $project->place }}</dd></div>
                            @endif
                        </dl>
                    </header>

                    <div class="prose-site project-story" data-reveal>
                        @if ($project->excerpt)
                            <p class="lead">{{ $project->excerpt }}</p>
                        @endif
                        {!! \App\Support\Html::paragraphs($project->description) !!}
                    </div>
                </div>
            </div>

            @if ($project->galleryItems())
                <section aria-labelledby="galeriya" style="margin-bottom: clamp(72px, 9vw, 128px)">
                    <x-section-heading title="Галерия" id="galeriya" />
                    <x-gallery :items="$project->galleryItems()" ratio="3x4" label="Снимки от {{ $project->title }}" />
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
