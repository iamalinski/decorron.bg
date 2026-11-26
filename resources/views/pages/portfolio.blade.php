@extends('layouts.app')

@section('content')
    <x-breadcrumbs />

    <x-page-intro script="истории в детайли" eyebrow="Портфолио" title="Декорации от наши събития" lead="Рождени дни, кръщенета, сватби и корпоративни празници – всяко събитие е подредено според историята и стила на домакините." ornament="arch" />

    <section class="section section--tight" style="padding-top: 0" aria-label="Проекти">
        <div class="container-site">
            @if ($eventTypes->count() > 1)
                @php
                    $filterItems = collect([['label' => 'Всички', 'url' => route('portfolio.index'), 'active' => ! $activeType]])
                        ->merge($eventTypes->map(fn ($t) => ['label' => $t->name, 'url' => $t->url(), 'active' => $activeType?->is($t)]))
                        ->all();
                @endphp
                <x-filter-nav :items="$filterItems" label="Вид събитие" />
            @endif

            @if ($projects->isNotEmpty())
                <h2 class="sr-only">Проекти{{ $activeType ? ' – '.$activeType->name : '' }}</h2>
                <div class="grid-cards">
                    @foreach ($projects as $project)
                        <x-project-card :project="$project" :eager="$loop->first" />
                    @endforeach
                </div>
                {{ $projects->links() }}
            @else
                <p class="lead">Скоро ще добавим проекти в тази категория.</p>
            @endif

            <div style="margin-top: clamp(56px, 7vw, 96px)">
                <x-cta-band title="Да подредим и вашето събитие" />
            </div>
        </div>
    </section>
@endsection
