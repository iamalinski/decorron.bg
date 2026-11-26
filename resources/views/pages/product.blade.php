@extends('layouts.app')

@section('content')
    <x-breadcrumbs />

    <article class="section section--tight" style="padding-top: clamp(24px, 3vw, 40px)">
        <div class="container-site product__grid">
            <x-gallery :items="$product->galleryItems()" layout="product" label="Снимки на {{ $product->name }}" :eager-first="true" />

            <div class="product__info">
                <p class="eyebrow"><a href="{{ $product->category->url() }}">{{ $product->category->name }}</a></p>
                <h1 class="break-anywhere">{{ $product->name }}</h1>

                <div class="product__price">
                    <x-price :product="$product" :large="true" />
                    <p class="product__price-note">
                        @if ($product->hasPrice())
                            Цената е ориентировъчна и се уточнява според размера, цветовете и мястото на събитието.
                        @else
                            Цената зависи от размера и детайлите. Изпратете запитване за индивидуална оферта.
                        @endif
                    </p>
                </div>

                @if ($product->short_description)
                    <p class="lead">{{ $product->short_description }}</p>
                @endif

                <div class="btn-row">
                    <a class="btn" href="{{ route('contact', ['produkt' => $product->slug]) }}#forma">Изпрати запитване</a>
                    @if ($settings->phone)
                        <a class="btn btn--outline" href="{{ $settings->phoneHref() }}"><x-glyph name="phone" /> Обадете се</a>
                    @endif
                </div>

                @if (! empty($product->included))
                    <section aria-labelledby="vklyuchva">
                        <h2 id="vklyuchva" style="font-size: 1.6rem; margin-bottom: 8px">Какво включва</h2>
                        <dl class="included">
                            @foreach ($product->included as $row)
                                <div>
                                    <dt>{{ $row['label'] ?? '' }}</dt>
                                    <dd>{{ $row['value'] ?? '' }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    </section>
                @endif

                @if ($product->description)
                    <section aria-labelledby="opisanie">
                        <h2 id="opisanie" style="font-size: 1.6rem; margin-bottom: 8px">Описание</h2>
                        <div class="prose-site text-soft">{!! \App\Support\Html::paragraphs($product->description) !!}</div>
                    </section>
                @endif
            </div>
        </div>
    </article>

    @if ($projects->isNotEmpty())
        <section class="section section--tight" aria-labelledby="v-proekti">
            <div class="container-site">
                <x-section-heading eyebrow="Портфолио" title="Тази декорация в наши проекти" id="v-proekti" />
                <div class="grid-cards">
                    @foreach ($projects as $project)
                        <x-project-card :project="$project" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($related->isNotEmpty())
        <section class="section section--linen" aria-labelledby="podobni">
            <div class="container-site">
                <x-section-heading :eyebrow="$product->category->name" title="Може да харесате още" id="podobni" />
                <div class="grid-cards">
                    @foreach ($related as $item)
                        <x-product-card :product="$item" :show-category="false" />
                    @endforeach
                </div>
                <div class="btn-row" style="margin-top: 40px">
                    <a class="link-arrow" href="{{ $product->category->url() }}">Всички от „{{ $product->category->name }}“ <x-glyph name="arrow-right" /></a>
                </div>
            </div>
        </section>
    @endif
@endsection
