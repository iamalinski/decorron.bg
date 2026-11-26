@extends('layouts.app')

@section('content')
    <x-breadcrumbs />

    <x-page-intro script="ще се радваме да ви чуем" eyebrow="Контакти" title="Запитване за декорация" lead="Разкажете ни за повода, датата и мястото. Отговаряме до един работен ден с идеи и ориентировъчна оферта." ornament="sprig" />

    <section class="section section--tight" style="padding-top: 0" aria-labelledby="forma-zaglavie">
        <div class="container-site contact__grid">
            <div class="form-card" data-reveal>
                <h2 id="forma-zaglavie" class="product__subtitle" style="margin-bottom: 28px">Изпратете ни съобщение</h2>
                <x-contact-form :product="$product" />
            </div>
            <x-contact-details data-reveal />
        </div>
    </section>
@endsection
