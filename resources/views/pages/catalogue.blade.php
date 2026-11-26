@extends('layouts.app')

@section('content')
    <x-breadcrumbs />

    <x-page-intro script="цени и вдъхновение" eyebrow="Цени · всички цени са в евро" :title="$heading" :lead="$intro" ornament="olive" />

    <section class="section section--tight" style="padding-top: 0" aria-label="Продукти">
        <div class="container-site">
            @php
                $filterItems = collect([['label' => 'Всички', 'url' => route('catalogue.index'), 'active' => ! $category]])
                    ->merge($categories->map(fn ($c) => ['label' => $c->name, 'url' => $c->url(), 'active' => $category?->is($c)]))
                    ->all();
            @endphp
            <x-filter-nav :items="$filterItems" label="Категории декорации" />

            @if ($products->isNotEmpty())
                <h2 class="sr-only">Продукти{{ $category ? ' в категория '.$category->name : '' }}</h2>
                <div class="grid-cards">
                    @foreach ($products as $product)
                        <x-product-card :product="$product" :show-category="! $category" :eager="$loop->first" />
                    @endforeach
                </div>
                {{ $products->links() }}
            @else
                <p class="lead">В момента няма публикувани продукти в тази категория. Изпратете ни запитване и ще предложим подходяща декорация.</p>
            @endif

            @if ($category?->body)
                <div class="prose-site text-soft" style="margin-top: clamp(48px, 6vw, 80px)">
                    {!! \App\Support\Html::paragraphs($category->body) !!}
                </div>
            @endif

            <div style="margin-top: clamp(56px, 7vw, 96px)">
                <x-cta-band />
            </div>
        </div>
    </section>
@endsection
