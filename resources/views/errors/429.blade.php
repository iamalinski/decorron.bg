@php
    app(\App\Services\SeoService::class)->title('Твърде много опити')->noindex();
@endphp
@extends('layouts.app')

@section('content')
    <section class="error-page">
        <div class="container-site" style="display: grid; gap: 24px; max-width: 760px">
            <h1>Твърде много опити</h1>
            <p class="lead">Изпратихте няколко запитвания за кратко време. Моля, опитайте отново след няколко минути или ни пишете директно на {{ $settings->email }}.</p>
            <div class="btn-row">
                <a class="btn" href="{{ route('home') }}">Към началната страница</a>
            </div>
        </div>
    </section>
@endsection
