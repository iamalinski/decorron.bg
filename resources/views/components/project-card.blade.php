@props(['project', 'headingLevel' => 'h3', 'eager' => false])
<article class="card">
    <div class="mat">
    <div class="frame frame--4x3" @unless ($eager) data-reveal="image" @endunless>
        <x-picture :path="$project->cover" :eager="$eager" :alt="$project->cover_alt ?: $project->title" sizes="(min-width: 80rem) 400px, (min-width: 64rem) 31vw, (min-width: 40rem) 48vw, 100vw" />
    </div>
    </div>
    <div class="card__body" data-reveal>
        @if ($project->eventType)
            <p class="card__meta">{{ $project->eventType->name }}</p>
        @endif
        <{{ $headingLevel }} class="card__title">
            <a class="card__link" href="{{ $project->url() }}">{{ $project->title }}</a>
        </{{ $headingLevel }}>
    </div>
</article>
