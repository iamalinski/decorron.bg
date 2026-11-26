@extends('layouts.app')

@section('content')
    <x-breadcrumbs />

    <header class="page-intro">
        <x-ornament name="sprig" class="ornament--corner ornament--hide-sm" style="right: 3%; top: 24px; width: 200px;" />
        <div class="container-site page-intro__inner">
            <p class="eyebrow">Контакти</p>
            <h1>Запитване за декорация</h1>
            <p class="lead">Разкажете ни за повода, датата и мястото. Отговаряме до един работен ден с идеи и ориентировъчна оферта.</p>
        </div>
    </header>

    <section class="section section--tight" style="padding-top: 0" aria-labelledby="forma-zaglavie">
        <div class="container-site contact__grid">
            <div>
                <h2 id="forma-zaglavie" style="margin-bottom: 24px">Изпратете ни съобщение</h2>
                <x-contact-form :product="$product" />
            </div>
            <x-contact-details />
        </div>
    </section>
@endsection
