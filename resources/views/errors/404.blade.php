@php
    app(\App\Services\SeoService::class)
        ->title('Страницата не е намерена')
        ->description('Страницата, която търсите, не съществува или е преместена. Разгледайте цените и портфолиото на Decorron.')
        ->noindex();
@endphp
@extends('layouts.app')

@section('content')
    <section class="error-page">
        <div class="container-site" style="display: grid; gap: 24px; max-width: 760px">
            <p class="error-page__code" aria-hidden="true">404</p>
            <h1>Тази страница не е намерена</h1>
            <p class="lead">Възможно е адресът да е променен или страницата да е премахната. Ето откъде можете да продължите:</p>
            <div class="btn-row">
                <a class="btn" href="{{ route('home') }}">Към началната страница</a>
                <a class="btn btn--outline" href="{{ route('catalogue.index') }}">Виж цените</a>
            </div>
        </div>
    </section>
@endsection
