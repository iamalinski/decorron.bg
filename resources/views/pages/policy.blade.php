@extends('layouts.app')

@section('content')
    <x-breadcrumbs />

    <header class="page-intro">
        <div class="container-site page-intro__inner">
            <h1>{{ $heading }}</h1>
        </div>
    </header>

    <section class="section section--tight" style="padding-top: 0">
        <div class="container-site">
            <div class="prose-site">
                {!! \App\Support\Html::clean($content) !!}
            </div>
        </div>
    </section>
@endsection
