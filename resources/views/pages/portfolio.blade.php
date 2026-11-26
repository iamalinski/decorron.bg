@extends('layouts.app')

@section('content')
    <x-breadcrumbs />

    <header class="page-intro">
        <x-ornament name="arch" class="ornament--corner ornament--hide-sm" style="right: 4%; top: -10px; width: 140px;" />
        <div class="container-site page-intro__inner">
            <p class="eyebrow">Портфолио</p>
            <h1>Декорации от наши събития</h1>
            <p class="lead">Рождени дни, кръщенета, сватби и корпоративни празници – всяко събитие е подредено според историята и стила на домакините.</p>
        </div>
    </header>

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
