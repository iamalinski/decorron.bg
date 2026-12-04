{{--
    Portfolio card: the vertical photo on the left, the text on the right (left-aligned).
--}}
@props(['project', 'headingLevel' => 'h3', 'eager' => false])
<article class="card card--project">
    <div class="mat card__media">
        <div class="frame frame--3x4" @unless ($eager) data-reveal="image" @endunless>
            <x-picture :path="$project->cover" :eager="$eager" :alt="$project->cover_alt ?: $project->title" sizes="(min-width: 80rem) 250px, (min-width: 48rem) 20vw, 40vw" />
        </div>
    </div>
    <div class="card__body" data-reveal>
        @if ($project->eventType)
            <p class="card__meta">{{ $project->eventType->name }}</p>
        @endif
        <{{ $headingLevel }} class="card__title">
            <a class="card__link" href="{{ $project->url() }}">{{ $project->title }}</a>
        </{{ $headingLevel }}>
        @if ($project->excerpt)
            <p class="card__text">{{ $project->excerpt }}</p>
        @endif
        @if ($project->place)
            <p class="card__place">{{ $project->place }}</p>
        @endif
        <span class="card__more" aria-hidden="true">Разгледайте <x-glyph name="arrow-right" /></span>
    </div>
</article>
