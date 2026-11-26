@extends('layouts.app')

@section('content')
    <x-breadcrumbs />

    <x-page-intro eyebrow="Decorron" :title="$heading" />

    <section class="section section--tight" style="padding-top: 0">
        <div class="container-site">
            <div class="prose-site">
                {!! \App\Support\Html::clean($content) !!}
            </div>
        </div>
    </section>
@endsection
